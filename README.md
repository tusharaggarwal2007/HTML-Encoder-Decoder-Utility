# HTML Encoder & Obfuscator Utility

> PHP + JavaScript web utility that wraps HTML/text into UTF-8 safe Base64 `document.write` loaders and decodes them back to readable source.

![PHP](https://img.shields.io/badge/PHP-777BB4?style=flat-square&logo=php&logoColor=white)
![JavaScript](https://img.shields.io/badge/JavaScript-F7DF1E?style=flat-square&logo=javascript&logoColor=black)
![TailwindCSS](https://img.shields.io/badge/Tailwind_CSS-38B2AC?style=flat-square&logo=tailwind-css&logoColor=white)

- **Live Demo:** [https://htmlenc.gt.tc/](https://htmlenc.gt.tc/)

---

## What This Project Does
- **Encode Mode (`encrypt`):** Accepts HTML or text via `POST`, Base64-encodes it in PHP (`base64_encode`), and outputs a `<script>document.write(new TextDecoder().decode(Uint8Array.from(atob('...'), c => c.charCodeAt(0))));</script>` wrapper.
- **Decode Mode (`decrypt`):** Extracts the Base64 string from `atob('...')` (if present), strips wrapper tags/quotes, and restores the original text via `base64_decode`.
- **Safe Form Reflection:** Uses `htmlspecialchars($input_data)` when rendering user input back into the `<textarea>`.

---

## What I Learned (Security Concept: Encoding vs. XSS Defense)
- **Encoding Is Not Sanitization:** Base64 + `document.write` is reversible encoding/obfuscation — the browser still **executes** the decoded HTML/JS, so it does **not** prevent XSS.
- **Real XSS Defense:** Preventing XSS requires context-aware output encoding (such as `htmlspecialchars()` in HTML body context) and avoiding dangerous DOM sinks like `document.write()`.
- **UTF-8 Browser Decoding:** Why `atob()` alone corrupts multi-byte characters/emojis and how `TextDecoder` + `Uint8Array` preserves UTF-8.

---

## How to Run
1. Open the live app at [https://htmlenc.gt.tc/](https://htmlenc.gt.tc/), **or** run locally with PHP:
   ```bash
   git clone https://github.com/tusharaggarwal2007/HTML-Encoder-Decoder-Utility.git && cd HTML-Encoder-Decoder-Utility
   ```
2. *(Reminder: Push `core-engine.php` and `index.php` to this repo)* Start PHP's built-in server:
   ```bash
   php -S localhost:8000
   ```
3. Visit `http://localhost:8000` in your browser.

---

## Project Structure
```text
HTML-Encoder-Decoder-Utility/
├── core-engine.php      # [To push] Base64 encode/decode logic + HTTPS redirect
├── index.php            # [To push] Dark terminal UI & copy/load JS helpers
└── README.md
```

---

## Disclaimer
Learning project built for foundations in PHP/JS encoding and browser execution behavior. Do not use Base64 wrappers as a security control.
