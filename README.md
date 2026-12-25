# shanesharbo.com

My personal website, for my resume and the web projects I have been working on. I am using it to learn web development, so it is a work in progress.

**Live site:** https://shanesharbo.com

## What's on it

**Class projects** (`classwork/`)

- Web Development Methodologies, with a quiz
- Basic and intermediate PHP examples
- Voice to Text
- HFCC Tuition Calculator
- Grade Calculator
- Rock Paper Scissors
- Color Mixer
- Coin Flipper, basic and advanced

**Personal projects** (`personal/`)

- Blackjack, played in the browser
- Voice Translator, using the speech and translation built into the browser

**Blog** (`blog/`)

- A 2001-style blog with an archive and search. Each post is one file in `blog/posts/`

## Built with

PHP, HTML, CSS and JavaScript, with no frameworks. It runs on an Apache web server.

## How it's laid out

| File | What it does |
|---|---|
| `index.php` | Home page |
| `resume.php` | Resume, with a PDF version to download |
| `contact.php` | Contact form (a test version, it does not send anything yet) |
| `menu.php` | The list of links for the menu, the home page buttons and the tab pages |
| `tab.php` | A page for each menu tab, with its links and descriptions |
| `error.php` | "Page not found" page |
| `header.php` | Top of every page, including the main menu |
| `leftmenu.php` | "On This Page" menu, built from each page's headings |
| `footer.php` | Bottom of every page |
| `style.css` | Colors and layout for the whole site |

## Run it yourself

You need PHP installed.

```
git clone https://github.com/nanobanano27/shanesharbo.com.git
cd shanesharbo.com
php -S localhost:8000
```

Then open http://localhost:8000 in your browser.
