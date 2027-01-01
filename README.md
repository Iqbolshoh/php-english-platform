# 🔠 PHP English Platform

A personal **English vocabulary notebook** written in **plain PHP and MySQL**. 📒 Every user gets a private space to save words with their Uzbek translation, write example sentences for each word, keep short reading texts with a translation, and then **test themselves** with two quizzes. 🎯 Words can be searched in English or Uzbek, read aloud by the browser, marked as favourites and exported to PDF. 📥

No framework, no Composer, no build step: PHP 8, MySQL, jQuery and a few CSS files. ⚡

<p align="left">
  <img src="https://img.shields.io/badge/PHP-8.x-777BB4.svg?style=for-the-badge&logo=php&logoColor=white" alt="PHP 8">
  <img src="https://img.shields.io/badge/MySQL-4479A1.svg?style=for-the-badge&logo=mysql&logoColor=white" alt="MySQL">
  <img src="https://img.shields.io/badge/JavaScript-%23F7DF1C.svg?style=for-the-badge&logo=javascript&logoColor=black" alt="JavaScript">
  <img src="https://img.shields.io/badge/jQuery-0769AD.svg?style=for-the-badge&logo=jquery&logoColor=white" alt="jQuery">
  <img src="https://img.shields.io/badge/HTML5-%23E34F26.svg?style=for-the-badge&logo=html5&logoColor=white" alt="HTML5">
  <img src="https://img.shields.io/badge/CSS3-%231572B6.svg?style=for-the-badge&logo=css3&logoColor=white" alt="CSS3">
  <img src="https://img.shields.io/badge/License-MIT-green.svg?style=for-the-badge" alt="MIT License">
</p>

## 📚 Table of Contents

- [✨ Features](#-features)
- [📸 Screenshots](#-screenshots)
- [🧭 How to Use](#-how-to-use)
- [🚀 Getting Started](#-getting-started)
- [🗂 Structure](#-structure)
- [🗄 Database](#-database)
- [🛡 Security Notes](#-security-notes)
- [🛠 Tech Stack](#-tech-stack)
- [🤝 Contributing](#-contributing)
- [📄 License](#-license)
- [📬 Connect with Me](#-connect-with-me)

## ✨ Features

- 🔐 **Accounts**: sign up (first name, last name, email, username, password) and log in. The username and email are checked live while you type, and again on the server. A login lasts 30 days.
- 📖 **Dictionary**: save a word with its translation and an optional definition. Search as you type in **English or Uzbek**, with the match highlighted.
- 🔊 **Listen**: every word, sentence and text has a speaker button that reads it aloud with the browser's speech synthesis.
- ❤️ **Favourites**: like words, sentences and texts, then show only the liked ones with the heart filter.
- ℹ️ **Word card**: translation, definition, a link to the word's sentences, edit and delete.
- 🗣 **Sentences**: write example sentences for one of your words, with a translation. Each word has its own sentence page.
- 📜 **Texts**: keep short reading texts (title, English text, translation) and open them in a card.
- 🎯 **Vocabulary test**: you see the Uzbek word and pick the English one from 4 options. 10 to 300 questions, taken at random, from your favourites, from the first words or from the newest ones. Right and wrong answers are coloured after you submit.
- 🧩 **Order sentences test**: the translation is shown and the English words are shuffled; click them in the right order. 5 to 100 sentences, all or favourites only.
- 📥 **PDF export** of your dictionary, sentences and texts (FPDF).
- 👤 **Profile**: change your name, password and profile picture (JPG, PNG, GIF or WebP up to 2 MB).
- 👥 **User list** for the site owner (the `iqbolshoh` account).
- 📱 **Mobile friendly**: a burger menu and stacked controls from 390 px phones up to wide desktops.

> 🇺🇿 The interface is in English. Translations are meant to be in Uzbek (the demo dictionary uses the new Uzbek Latin alphabet), but any language works.

## 📸 Screenshots

All screenshots are of the current code, taken in headless Chrome at 1366 px (desktop) and 390 px (mobile); the app pages are logged in as the demo `admin` account.

### 🔐 Log in and sign up

| Log in | Wrong password | Sign up | Mobile |
| :---: | :---: | :---: | :---: |
| <img src="screenshots/login.webp" alt="Login page" width="260"> | <img src="screenshots/login-error.webp" alt="Login with a wrong password" width="260"> | <img src="screenshots/signup.webp" alt="Sign up page" width="260"> | <img src="screenshots/login-mobile.webp" alt="Login page on mobile" width="120"> |

### 🏠 Home

| Desktop | Mobile |
| :---: | :---: |
| <img src="screenshots/home.webp" alt="Home page" width="600"> | <img src="screenshots/home-mobile.webp" alt="Home page on mobile" width="220"> |

### 📖 Dictionary

| Word list | Search with highlight | Word card |
| :---: | :---: | :---: |
| <img src="screenshots/dictionary.webp" alt="Dictionary word list" width="300"> | <img src="screenshots/dictionary-search.webp" alt="Dictionary search" width="300"> | <img src="screenshots/dictionary-word-info.webp" alt="Word card with translation and definition" width="300"> |

| Favourites only | Add a word | Mobile | Mobile menu |
| :---: | :---: | :---: | :---: |
| <img src="screenshots/dictionary-liked.webp" alt="Liked words only" width="260"> | <img src="screenshots/dictionary-add.webp" alt="Add word form" width="260"> | <img src="screenshots/dictionary-mobile.webp" alt="Dictionary on mobile" width="120"> | <img src="screenshots/menu-mobile.webp" alt="Open burger menu on mobile" width="120"> |

### 🗣 Sentences

| All sentences | Sentences of one word | Add a sentence |
| :---: | :---: | :---: |
| <img src="screenshots/sentences.webp" alt="Sentence list" width="300"> | <img src="screenshots/word-sentences.webp" alt="Sentences of the word apple" width="300"> | <img src="screenshots/sentences-add.webp" alt="Add sentence form" width="300"> |

### 📜 Texts

| Text list | Text card |
| :---: | :---: |
| <img src="screenshots/texts.webp" alt="Text list" width="400"> | <img src="screenshots/texts-info.webp" alt="Text card with translation" width="400"> |

### 🎯 Exercises

| Exercise menu | Vocabulary test | Checked answers |
| :---: | :---: | :---: |
| <img src="screenshots/exercise.webp" alt="Exercise menu" width="300"> | <img src="screenshots/exercise-vocabulary.webp" alt="Vocabulary test" width="300"> | <img src="screenshots/exercise-vocabulary-result.webp" alt="Vocabulary test after submitting" width="300"> |

| Order sentences | Checked answers | Vocabulary test on mobile |
| :---: | :---: | :---: |
| <img src="screenshots/exercise-sentences.webp" alt="Order sentences test" width="300"> | <img src="screenshots/exercise-sentences-result.webp" alt="Order sentences test after submitting" width="300"> | <img src="screenshots/exercise-vocabulary-mobile.webp" alt="Vocabulary test on mobile" width="140"> |

### ⚙️ Settings

| Settings | Profile |
| :---: | :---: |
| <img src="screenshots/settings.webp" alt="Settings menu with PDF downloads" width="400"> | <img src="screenshots/profile.webp" alt="Profile form" width="400"> |

## 🧭 How to Use

1. 🔐 Log in with a demo account or create your own on **Sign Up**:

   | Username | Password | What it has |
   | --- | --- | --- |
   | `admin` | `IQBOLSHOH` | 120 demo words with translations and definitions |
   | `iqbolshoh` | `IQBOLSHOH` | an empty notebook + the **Users** page in Settings |

2. 📖 Open **Dictionary** → **Add a word**. Type the word, its translation and (optionally) a definition.
3. 🔎 Type in the search box to filter; switch the language box to **Uzbek** to search by translation. Tap ❤️ to like a word, ℹ️ to open its card.
4. 🗣 From a word card, press **Sentences** to see or add sentences for that word.
5. 📜 Add reading texts in **Texts**.
6. 🎯 Go to **Exercise**, pick the number of questions and a filter, answer, then press **Submit Test**. **Refresh Test** gives a new set.
7. 📥 Download your data as PDF in **Settings**, change your name, password or picture in **Profile**, and log out there.

> 🔒 The demo password is public. Change it on the Profile page after your first login, or remove the demo accounts from `database.sql` before you put the site online.

## 🚀 Getting Started

**Requirements:** PHP 8.0+ with the `mysqli` extension, MySQL 5.7+ or MariaDB 10.3+.

```bash
git clone https://github.com/Iqbolshoh/php-english-platform.git
cd php-english-platform
mysql -u root -p < database.sql        # creates the "english" database with demo data
```

The connection is read from environment variables; the defaults match a local XAMPP/MAMP install:

| Variable | Default |
| --- | --- |
| `DB_HOST` | `localhost` |
| `DB_USER` | `root` |
| `DB_PASS` | *(empty)* |
| `DB_NAME` | `english` |

Run it with PHP's built-in server:

```bash
DB_USER=root DB_PASS=secret php -S 127.0.0.1:8000
```

Open <http://127.0.0.1:8000>. On Apache or Nginx, put the folder in the web root (set the variables with `SetEnv` or `fastcgi_param`). The web server user must be able to write to `src/images/profile-image/` for profile pictures.

## 🗂 Structure

```
php-english-platform/
├── index.php               # 🏠 home menu
├── config.php              # 🗄 Database class (mysqli, prepared statements, password hashing)
├── check.php               # 🔐 login guard + CSRF check, included by every private page
├── last_page.php           # remembers the last opened page in a cookie
├── database.sql            # 🗄 schema + demo accounts and 120 words
├── includes/
│   ├── header.php          # top menu, burger menu, CSRF token for AJAX
│   ├── footer.php          # footer with social links
│   └── helpers.php         # 🧰 session start, escaping, search highlight, CSRF, PDF text
├── login/  signup/  logout/
├── dictionary/             # 📖 list, add, edit, delete, like, AJAX search (fetch_all.php)
├── sentences/              # 🗣 list, per-word page, add, edit, delete, like
├── texts/                  # 📜 list, add, edit, delete, like
├── exercise/               # 🎯 vocabulary.php and sentence.php quizzes
├── settings/               # ⚙️ profile, user list, PDF exports, FPDF 1.86
├── src/
│   ├── css/                # one stylesheet per page type
│   ├── js/                 # page scripts, jQuery 3.6.0, SweetAlert2 11
│   └── images/             # logo, default avatar, uploaded profile pictures
└── screenshots/            # README images
```

## 🗄 Database

Seven tables, all rows belong to a user (`ON DELETE CASCADE`):

| Table | Columns |
| --- | --- |
| `users` | `first_name`, `last_name`, `email` (unique), `username` (unique), `password`, `profile_picture`, `created_at` |
| `words` | `user_id`, `word`, `translation`, `definition` |
| `sentences` | `user_id`, `word_id`, `sentence`, `translation` |
| `texts` | `user_id`, `title`, `content`, `translation` |
| `liked_words`, `liked_sentences`, `liked_texts` | `user_id` + the liked row's id |

## 🛡 Security Notes

- 🔑 Passwords are stored with `password_hash()`. The demo accounts ship with an older HMAC hash that is re-hashed on the first successful login.
- 🍪 Sessions use HttpOnly, SameSite=Lax cookies, strict mode, and a new id after login.
- 🧾 Every POST needs a CSRF token (sent automatically with AJAX requests).
- 👤 Every query is limited to the logged-in user's own rows; all queries use prepared statements.
- 🖼 Profile pictures must be real images; they get a random name and an extension from the detected type.
- 🚫 Database errors are logged, not shown to the visitor.

## 🛠 Tech Stack

- 🐘 **PHP 8**: sessions, mysqli prepared statements, file uploads
- 🐬 **MySQL / MariaDB**: seven tables with foreign keys
- ⚡ **jQuery 3.6** + **SweetAlert2 11**: AJAX search, dialogs
- 🔊 **Web Speech API**: reading words and sentences aloud
- 📄 **FPDF 1.86**: PDF exports
- 🎨 **Font Awesome 6** icons from a CDN

## 🤝 Contributing

Ideas and pull requests are welcome! 🙌 Some good next steps:

- 📊 progress statistics (words learned, test scores over time)
- 🔁 spaced repetition for the vocabulary test
- 🌍 a UTF-8 font for the PDF exports (FPDF core fonts are Windows-1252, so `ş` and `ğ` print as `s` and `g`)
- 📥 importing words from a CSV file

1. Fork the repo
2. Create a branch: `git checkout -b feature/my-idea`
3. Commit your changes: `git commit -m "feat: add my idea"`
4. Push and open a pull request

## 📄 License

This project is released under the [MIT License](LICENSE). FPDF in `settings/fpdf186/` has its own permissive license (`settings/fpdf186/license.txt`).

## 📬 Connect with Me

<p align="left">
  <a href="https://iqbolshoh.uz" target="_blank"><img src="https://img.shields.io/badge/Website-iqbolshoh.uz-0A66C2?style=for-the-badge&logo=google-chrome&logoColor=white" alt="Website"></a>
  <a href="mailto:iilhomjonov777@gmail.com" target="_blank"><img src="https://img.shields.io/badge/Email-iilhomjonov777@gmail.com-D14836?style=for-the-badge&logo=gmail&logoColor=white" alt="Email"></a>
  <a href="https://github.com/iqbolshoh" target="_blank"><img src="https://img.shields.io/badge/GitHub-iqbolshoh-181717?style=for-the-badge&logo=github&logoColor=white" alt="GitHub"></a>
  <a href="https://linkedin.com/in/iqbolshoh" target="_blank"><img src="https://img.shields.io/badge/LinkedIn-iqbolshoh-0077B5?style=for-the-badge&logo=linkedin&logoColor=white" alt="LinkedIn"></a>
  <a href="https://t.me/+998997799333" target="_blank"><img src="https://img.shields.io/badge/Telegram-+998997799333-26A5E4?style=for-the-badge&logo=telegram&logoColor=white" alt="Telegram"></a>
  <a href="https://wa.me/998997799333" target="_blank"><img src="https://img.shields.io/badge/WhatsApp-+998997799333-25D366?style=for-the-badge&logo=whatsapp&logoColor=white" alt="WhatsApp"></a>
  <a href="https://instagram.com/iqbolshoh.dev" target="_blank"><img src="https://img.shields.io/badge/Instagram-iqbolshoh.dev-E4405F?style=for-the-badge&logo=instagram&logoColor=white" alt="Instagram"></a>
  <a href="https://x.com/iqbolshoh_dev" target="_blank"><img src="https://img.shields.io/badge/X-iqbolshoh__dev-000000?style=for-the-badge&logo=x&logoColor=white" alt="X"></a>
  <a href="https://www.youtube.com/@iqbolshoh_dev" target="_blank"><img src="https://img.shields.io/badge/YouTube-@iqbolshoh__dev-FF0000?style=for-the-badge&logo=youtube&logoColor=white" alt="YouTube"></a>
</p>
