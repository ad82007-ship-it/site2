import { mkdirSync, writeFileSync, readFileSync, existsSync } from 'node:fs';
import { statSync } from 'node:fs';

// Build a static preview page describing the theme package. The WordPress
// theme itself cannot run in a Node host; it is installed as a ZIP.

mkdirSync('dist', { recursive: true });

const zipPath = 'techstore-custom.zip';
const zipSize = existsSync(zipPath) ? statSync(zipPath).size : 0;
const zipInfo = zipSize ? `${(zipSize / 1024).toFixed(1)} KB` : 'not found';

const files = [
  'techstore-custom/style.css',
  'techstore-custom/functions.php',
  'techstore-custom/header.php',
  'techstore-custom/footer.php',
  'techstore-custom/front-page.php',
  'techstore-custom/index.php',
  'techstore-custom/home.php',
  'techstore-custom/page.php',
  'techstore-custom/single.php',
  'techstore-custom/archive.php',
  'techstore-custom/search.php',
  'techstore-custom/404.php',
  'techstore-custom/comments.php',
  'techstore-custom/sidebar.php',
  'techstore-custom/woocommerce.php',
  'techstore-custom/rtl.css',
  'techstore-custom/screenshot.png',
  'techstore-custom/README.txt',
  'techstore-custom/inc/setup.php',
  'techstore-custom/inc/customizer.php',
  'techstore-custom/inc/woocommerce.php',
  'techstore-custom/inc/template-tags.php',
  'techstore-custom/inc/icons.php',
  'techstore-custom/inc/search-form.php',
  'techstore-custom/inc/ajax.php',
  'techstore-custom/assets/js/main.js',
  'techstore-custom/assets/css/fonts.css',
  'techstore-custom/template-parts/content-card.php',
];

const fileList = files
  .filter(existsSync)
  .map(
    (f) =>
      `<li><code>${f.replace('techstore-custom/', '')}</code></li>`
  )
  .join('\n');

const html = `<!doctype html>
<html lang="fa" dir="rtl">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>TechStore Custom — پوسته وردپرس</title>
<style>
  :root { --navy:#0b2545; --accent:#1668e3; --bg:#f6f8fb; --text:#1b2a3d; --muted:#5c6b82; --border:#e5eaf1; }
  * { box-sizing:border-box; }
  body { margin:0; background:var(--bg); color:var(--text); font-family:Tahoma,"Segoe UI",Arial,sans-serif; line-height:1.9; }
  .wrap { max-width:880px; margin:0 auto; padding:48px 20px; }
  .card { background:#fff; border:1px solid var(--border); border-radius:16px; padding:40px; box-shadow:0 4px 12px rgba(11,37,69,.08); }
  h1 { color:var(--navy); margin:0 0 8px; font-size:1.7rem; }
  .badge { display:inline-block; background:#e8f1fd; color:var(--accent); border-radius:999px; padding:4px 14px; font-size:.8rem; font-weight:700; margin-bottom:16px; }
  p { color:var(--muted); }
  .stats { display:flex; gap:16px; flex-wrap:wrap; margin:24px 0; }
  .stat { flex:1; min-width:140px; background:var(--bg); border:1px solid var(--border); border-radius:12px; padding:16px 20px; }
  .stat b { display:block; color:var(--navy); font-size:1.3rem; }
  .stat span { font-size:.8rem; color:var(--muted); }
  h2 { color:var(--navy); font-size:1.1rem; margin:32px 0 12px; }
  ul { list-style:none; padding:0; columns:2; gap:16px; }
  li { padding:6px 0; border-bottom:1px dashed var(--border); font-size:.82rem; }
  code { direction:ltr; unicode-bidi:embed; color:var(--accent); font-size:.8rem; }
  ol { color:var(--muted); }
  .note { background:#fff8ec; border:1px solid #f3ddb0; border-radius:12px; padding:16px 20px; color:#7a5b16; font-size:.9rem; margin-top:24px; }
</style>
</head>
<body>
<div class="wrap">
  <div class="card">
    <span class="badge">پوسته وردپرس + ووکامرس</span>
    <h1>TechStore Custom</h1>
    <p>پوسته فارسی و راست‌چین فروشگاهی برای وردپرس و ووکامرس — آماده نصب به صورت فایل ZIP.</p>

    <div class="stats">
      <div class="stat"><b>1.0.0</b><span>نسخه پوسته</span></div>
      <div class="stat"><b>${files.filter(existsSync).length}</b><span>فایل‌های پوسته</span></div>
      <div class="stat"><b>${zipInfo}</b><span>حجم فایل نصب</span></div>
    </div>

    <h2>نصب در وردپرس</h2>
    <ol>
      <li>پیشخوان وردپرس → نمایش → پوسته‌ها → افزودن → بارگذاری پوسته</li>
      <li>انتخاب فایل <code>techstore-custom.zip</code> و نصب و فعال‌سازی</li>
      <li>افزونه ووکامرس را نصب و راه‌اندازی کنید</li>
      <li>از بخش «سفارشی‌سازی» لوگو، بنر اصلی و بنرهای تبلیغاتی را تنظیم کنید</li>
    </ol>

    <h2>فایل‌های پوسته</h2>
    <ul>
      ${fileList}
    </ul>

    <div class="note">
      این صفحه فقط یک پیش‌نمایش ثابت است. پوسته باید روی یک سرور وردپرس (کم‌هزینه یا لوکال با نرم‌افزارهایی مثل Local یا XAMPP) نصب شود تا اجرا شود.
    </div>
  </div>
</div>
</body>
</html>
`;

writeFileSync('dist/index.html', html);
console.log('Built dist/index.html — static preview page for the WordPress theme package.');
