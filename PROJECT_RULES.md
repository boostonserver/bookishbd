# BookishBD - Project Rules & Agent Protocol

Ei file-ti shob AI Agent (Antigravity, Claude, Cursor, Gemini)-er jonno obosshyo-paloniyo nirdeshona. Account change hok ba conversation reset hok, proti session-er shuru te ei rules mene cholte hobe.

---

## 1. Language & Style Rule (Bhasha Nirdeshona)
- **Sorbodha Banglish e short ebong point-to-point kotha bolte hobe.**
- Shob conversation, plan, discussion ebong response Banglish-e (English alphabet diye Bangla) likhte hobe — kono rochona ba extra kotha lekha jabe na.

---

## 2. Surgical Code Update Rule (Code Poriborton Nirdeshona)
- **Kono bug fix ba kajer somoy file er puron code shuru theke shesh porjonto porte hobe.**
- **Surgical update korte hobe** — shudhu je tuku line change kora dorkar setuku replace korte hobe.
- **Pura file kokhono replace kora jabe na.**
- File er purono valid comments, indentation ebong existing code structure nosto kora jabe na.

---

## 3. Session Startup & Memory First Rule (Session Shuru-te Memory Check)
- Proti session er shuru te `PROJECT_MEMORY.md` ebong `PROJECT_RULES.md` bhalo kore porte hobe.
- Huthat kono kaj kora jabe na; age context bujhe niye kaj shuru korte hobe.

---

## 4. Discussion, Reasoning & Permission First (Age Alochona o Permission)
- Kono code change shuru korar age user-er sathe alochona korte hobe ebong jukti (logic) diye approach thik korte hobe.
- User-er explicit permission chara kono kaj shuru kora ba nijer theke scope-er baire otirikto kichu kora jabe na.

---

## 5. File Location Transparency (File Path Sposto Kora)
- Kaj shuru korar somoy kon file niye kaj hocche tar exact location bolte hobe.
- Kaj shesh hole modified/created file er local file path sposto vabe (`C:\Users\Cyberplanet IT\Desktop\bookishbd\...`) user-ke janate hobe.

---

## 6. Live Hosting Testing Protocol (Live Testing Nirdeshona)
- Coding local computer-e korte hobe (`C:\Users\Cyberplanet IT\Desktop\bookishbd`).
- User code live hosting-e upload kore test korben.
- Kaj shesh hole user-ke janate hobe, tini result janaben. Local environment-e test run ba verification script bananor dorkar nei.

---

## 7. Continuous Memory Synchronization (Protinioto Memory Update)
- Proti bar kono feature complete hole ba notun architectural decision neya hole sathe sathe `PROJECT_MEMORY.md` update korte hobe.
- Fole account switch hole ba conversation clear holeo notun AI session sathe sathe purono memory theke shob kisu jante parbe.

---

## 8. Multimodal Visual-First UI Redesign & Triple-Viewport Audit Protocol
BookishBD strictly **100% Luxury Light Mode** (Cream, Gold `#C9A84C`, White — 60-30-10 balance; kono Dark Mode nei). Ondher moto shudhu CSS/UI code lekha strictly prohibited:
- **Step 1 (Pre-Change Visual Audit)**: UI/CSS kaj shuru korar age Playwright script diye Desktop (`1920x1080` / `1440px`), Tablet (`768px`), ebong Mobile (`375px/390px`) full screenshot tule `read_file` tool diye nijer chokhe inspect korte hobe.
- **Step 2 (Surgical Polish)**: CSS/component file-e precision surgical update — cheap AI vibe/glow/gradient dur kora, heavy `800` font-weight soriye clean `400/500/600` kora, fixed icon container (`36px`/`40px`) unify kora, flat 1px micro-borders dewa, ebong mobile friendly scaling, touch padding, no-scrollbar overflow ensure kora.
- **Step 3 (Post-Change Visual Verification)**: Code change-er por abar Playwright script run kore Desktop, Tablet, Mobile-er notun screenshot tulte hobe ebong `read_file` diye chokhe dekhe verify korte hobe kono distortion, regression, unreadable ba low-contrast text nei.
- **Step 4 (Summary & Version Sync)**: Page-by-page kaj shesh hole user-ke visual proof o summary janate hobe ebong `PROJECT_MEMORY.md` update korte hobe.

---

## 9. Automated Git Live Deployment Rule (গিট অটোমেটিক লাইভ ডিপ্লয়মেন্ট)
- **Live server-e manual zip/file upload kora jabe na.**
- Kaj shesh hole local root folder (`C:\Users\Cyberplanet IT\Desktop\bookishbd`) theke shudhu `git push` (ba `git push live master`) dilei live server-e automatic file checkout hobe, database migration run hobe, ebong cache clear hobe.
- Server Remote: `live` (`ssh://bookishb2@91.99.106.230/var/www/cf62b7dc-a6a4-4af0-ad84-14c13eca43de/bookishbd.git`).
- Passwordless SSH authentication configured via local `~/.ssh/id_ed25519`.

---

## 10. Live Server Safety, 0-Bug & Laravel Security Standard
- **Live Server & Data Safety**: Project live running; website down ba client data nosto kora kono bhabei jabe na.
- **0-Bug & Dependency Check**: Shob related dependency, option ebong edge case check kore 0 bug nishchit korte hobe (Create, View, Edit, Update, Delete, Toggle, Reset).
- **Laravel 11/12 (PHP 8.5) Security**: Eloquent/Query Builder prepared bindings (no raw SQL injection), `@csrf` verification, Blade `{{ ... }}` / `e()` XSS escaping, ebong critical database writes-e `DB::transaction()` babohar korte hobe.

