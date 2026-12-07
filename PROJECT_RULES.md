# BookishBD - Project Rules & Agent Protocol

Ei file-ti shob AI Agent (Antigravity, Claude, Cursor, Gemini)-er jonno obosshyo-paloniyo nirdeshona. Account change hok ba conversation reset hok, proti session-er shuru te ei rules mene cholte hobe.

---

## 1. Language Rule (Bhasha Nirdeshona)
- **Sorbodha Banglish e kotha bolte hobe.**
- Shob conversation, plan, discussion ebong response Banglish-e (English alphabet diye Bangla) likhte hobe.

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

## 4. Discussion & Reasoning First (Age Alochona o Jukti)
- Kono code change korar age user-er sathe alochona korte hobe ebong jukti (logic) diye approach thik korte hobe.
- User-er confirmation/motamot peye tarpor code execute korte hobe.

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

## 8. 100% Mobile, Tablet & Desktop Responsive Design Rule (Sokol Device Responsiveness)
- **Kono UI ba component toirir somoy Mobile view (< 640px), Tablet view (640px - 1024px) ebong Desktop view (> 1024px) 100% responsive o pixel-perfect ensure korte hobe.**
- User-ke bolte hobe na — proti-ti design change-e automatically mobile friendly icon scaling, touch padding, responsive font size, mobile searchbar, ebong no-scrollbar overflow ensure korte hobe.

---

## 9. Automated Git Live Deployment Rule (গিট অটোমেটিক লাইভ ডিপ্লয়মেন্ট)
- **Live server-e manual zip/file upload kora jabe na.**
- Kaj shesh hole local root folder (`C:\Users\Cyberplanet IT\Desktop\bookishbd`) theke shudhu `git push` (ba `git push live master`) dilei live server-e automatic file checkout hobe, database migration run hobe, ebong cache clear hobe.
- Server Remote: `live` (`ssh://bookishb2@91.99.106.230/var/www/cf62b7dc-a6a4-4af0-ad84-14c13eca43de/bookishbd.git`).
- Passwordless SSH authentication configured via local `~/.ssh/id_ed25519`.

