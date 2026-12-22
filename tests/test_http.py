"""Joue le site par HTTP, comme un navigateur, contre une vraie base.

    python3 tests/test_http.py http://127.0.0.1:8082

Bibliothèque standard seulement. Chaque lancement crée ses propres comptes.
"""

import http.cookiejar
import json
import re
import sys
import time
import unittest
import urllib.error
import urllib.parse
import urllib.request

BASE = sys.argv.pop(1).rstrip("/") if len(sys.argv) > 1 and sys.argv[1].startswith("http") else "http://127.0.0.1:8082"
SUFFIX = f"{int(time.time() * 1000) % 10**9}"


class Browser:
    """Une session : ses cookies, et le jeton CSRF de la dernière page lue."""

    def __init__(self):
        self.opener = urllib.request.build_opener(
            urllib.request.HTTPCookieProcessor(http.cookiejar.CookieJar()))
        self.token = ""

    def open(self, query, data=None, headers=None):
        body = urllib.parse.urlencode(data).encode() if isinstance(data, dict) else data
        request = urllib.request.Request(f"{BASE}/index.php?{query}", body, headers or {})
        try:
            answer = self.opener.open(request, timeout=10)
        except urllib.error.HTTPError as error:
            answer = error
        text = answer.read().decode()
        found = re.search(r'name="csrf(?:_token|-token)" (?:value|content)="(\w+)"', text)
        self.token = found[1] if found else self.token
        return answer.status, text

    def post(self, query, token=None, **data):
        return self.open(query, {"csrf_token": self.token if token is None else token, **data})

    def register(self, name):
        self.open("page=register")
        self.name = f"{name}{SUFFIX}"
        self.email = f"{self.name}@test.local"
        _, page = self.post("page=register&action=submit", email=self.email, username=self.name, password="motdepasse")
        assert self.name in page, page[:500]
        return self

    def login(self, email, password="password"):
        self.open("page=login")
        self.post("page=login&action=submit", email=email, password=password)
        return self

    def publish(self, content):
        self.open("page=home")
        self.post("page=post&action=create", content=content)
        _, page = self.open("page=profile")
        return max(int(n) for n in re.findall(r"action=show&(?:amp;)?id=(\d+)\" class=\"btn small", page))

    def search(self, query):
        return json.loads(self.open(f"page=searchUsers&q={query}")[1])


def upload(name, content, token):
    border = "----limite"
    parts = [f'--{border}\r\nContent-Disposition: form-data; name="csrf_token"\r\n\r\n{token}\r\n'.encode(),
             f'--{border}\r\nContent-Disposition: form-data; name="avatar"; filename="{name}"\r\n\r\n'.encode(),
             content, f"\r\n--{border}--\r\n".encode()]
    return b"".join(parts), {"Content-Type": f"multipart/form-data; boundary={border}"}


class SocialFlowTest(unittest.TestCase):
    @classmethod
    def setUpClass(cls):
        cls.ana = Browser().register("ana")
        cls.ben = Browser().register("ben")
        cls.admin = Browser().login("admin@reseau.local")
        cls.ana_id = cls.ben.search(cls.ana.name)[0]["id_user"]
        cls.ben_id = cls.ana.search(cls.ben.name)[0]["id_user"]

    def likes(self, post):
        return int(re.search(r"❤️ (\d+)", self.ana.open(f"page=post&action=show&id={post}")[1])[1])

    def follows(self):
        return "page=friend&amp;action=unfollow" in self.ana.open(f"page=profile&action=show&id={self.ben_id}")[1]

    # ------------------------------------------------ requêtes forgées

    def test_a_link_changes_nothing(self):
        """Une balise <img> sur un autre site ne doit rien pouvoir faire."""
        post = self.ana.publish("à garder")
        self.ana.open(f"page=post&action=delete&id={post}")
        self.assertEqual(self.ana.open(f"page=post&action=show&id={post}")[0], 200)
        self.ana.open(f"page=post&action=like&id={post}")
        self.assertEqual(self.likes(post), 0)
        self.admin.open(f"page=admin&action=block-post&id={post}")
        self.assertEqual(self.ben.open(f"page=post&action=show&id={post}")[0], 200)

    def test_a_wrong_token_is_refused(self):
        post = self.ana.publish("à garder aussi")
        for query in (f"page=post&action=delete&id={post}", f"page=post&action=like&id={post}",
                      f"page=friend&action=follow&id={self.ben_id}", "page=profile&action=delete-account"):
            with self.subTest(query):
                self.assertEqual(self.ana.post(query, token="faux", password="motdepasse")[0], 403)
        self.assertEqual(self.ana.post("page=sendMessage", token="faux", to=self.ben_id, content="coucou")[0], 403)
        self.assertEqual(self.likes(post), 0)

    def test_the_buttons_still_work(self):
        post = self.ana.publish("mon post")
        self.ana.post(f"page=post&action=like&id={post}")
        self.assertEqual(self.likes(post), 1)
        self.ana.post(f"page=post&action=unlike&id={post}")
        self.assertEqual(self.likes(post), 0)
        self.ana.post(f"page=post&action=delete&id={post}")
        self.assertEqual(self.ana.open(f"page=post&action=show&id={post}")[0], 404)

    # ------------------------------------------------ droits et vie privée

    def test_nobody_deletes_the_post_of_another(self):
        post = self.ana.publish("à moi")
        self.ben.post(f"page=post&action=delete&id={post}")
        self.assertEqual(self.ana.open(f"page=post&action=show&id={post}")[0], 200)

    def test_the_profile_of_another_is_not_mine(self):
        self.ana.publish("publication d'Ana")
        _, page = self.ben.open(f"page=profile&action=show&id={self.ana_id}")
        self.assertIn(self.ana.name, page)
        self.assertNotIn("Mes publications", page)
        self.assertNotIn("action=delete", page)
        self.assertNotIn("updatePseudo", page)

    def test_following_from_the_profile(self):
        self.assertFalse(self.follows())
        self.ana.post(f"page=friend&action=follow&id={self.ben_id}")
        self.assertTrue(self.follows())
        self.ana.post(f"page=friend&action=unfollow&id={self.ben_id}")
        self.assertFalse(self.follows())

    def test_emails_stay_private(self):
        self.ana.post(f"page=friend&action=follow&id={self.ben_id}")
        self.assertNotIn("email", self.ana.search(self.ben.name)[0])
        self.assertEqual(self.ana.search("test.local"), [])
        self.assertNotIn(self.ben.email, self.ana.open("page=profile")[1])
        self.ana.post(f"page=friend&action=unfollow&id={self.ben_id}")

    def test_a_blocked_post_is_hidden_until_unblocked(self):
        post = self.ana.publish("contenu douteux")
        self.admin.open("page=admin")
        self.admin.post(f"page=admin&action=block-post&id={post}")
        self.assertEqual(self.ben.open(f"page=post&action=show&id={post}")[0], 404)
        self.assertNotIn("contenu douteux", self.ben.open(f"page=profile&action=show&id={self.ana_id}")[1])
        self.assertEqual(self.ben.post(f"page=post&action=comment&id={post}", comment="quand même")[0], 404)
        self.admin.post(f"page=admin&action=unblock-post&id={post}")
        self.assertEqual(self.ben.open(f"page=post&action=show&id={post}")[0], 200)

    def test_a_member_is_not_an_admin(self):
        self.assertNotIn("Tableau de bord", self.ana.open("page=admin")[1])

    # ------------------------------------------------ textes et fichiers

    def test_length_counts_characters_not_bytes(self):
        self.ana.publish("é" * 280)
        self.assertIn("é" * 280, self.ana.open("page=profile")[1])
        self.ana.open("page=home")
        _, page = self.ana.post("page=post&action=create", content="é" * 281)
        self.assertIn("trop long", page)

    def test_text_is_escaped(self):
        post = self.ana.publish("<script>alert(1)</script>")
        self.assertNotIn("<script>alert(1)", self.ana.open(f"page=post&action=show&id={post}")[1])

    def test_without_a_photo_the_initial_is_shown(self):
        page = self.ben.open("page=profile")[1]
        self.assertIn(f"%3E{self.ben.name[0].upper()}%3C%2Ftext", page)

    def test_an_avatar_must_be_an_image(self):
        self.ana.open("page=profile")
        body, headers = upload("photo.png", b"<?php echo 1;", self.ana.token)
        self.assertIn("image", self.ana.open("page=profile&action=updateAvatar", body, headers)[1])
        pixel = bytes.fromhex("47494638396101000100800000000000ffffff21f90401000000002c00000000010001000002024401003b")
        self.ana.open("page=profile")
        body, headers = upload("photo.gif", pixel, self.ana.token)
        self.assertIn("Photo de profil mise à jour", self.ana.open("page=profile&action=updateAvatar", body, headers)[1])

    def test_strange_ids_give_a_clean_answer(self):
        for query in ("page=post&action=show&id=abc", "page=profile&action=show&id=999999", "page=inconnue"):
            with self.subTest(query):
                self.assertEqual(self.ana.open(query)[0], 404)
        self.assertEqual(self.ana.open("page=fetchMessages&to=abc")[0], 404)
        self.assertEqual(self.ana.post("page=sendMessage", to=999999, content="x")[0], 404)

    # ------------------------------------------------ messages et compte

    def test_messages(self):
        self.assertEqual(self.ana.post("page=sendMessage", to=self.ben_id, content="Salut é")[0], 200)
        received = json.loads(self.ben.open(f"page=fetchMessages&to={self.ana_id}")[1])
        self.assertEqual(received[-1]["contenu"], "Salut é")
        self.assertIn(self.ana.name, self.ben.open("page=messages")[1])

    def test_an_account_with_messages_can_be_deleted(self):
        zoe = Browser().register("zoe")
        zoe.post("page=sendMessage", to=self.ben_id, content="adieu")
        zoe.open("page=profile")
        self.assertIn("Mot de passe incorrect", zoe.post("page=profile&action=delete-account", password="non")[1])
        zoe.post("page=profile&action=delete-account", password="motdepasse")
        self.assertEqual(self.ana.search(zoe.name), [])


if __name__ == "__main__":
    unittest.main()
