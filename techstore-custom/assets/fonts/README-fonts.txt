Place your Vazirmatn font files in this folder.

Required files for the webfont to activate:
  Vazirmatn-Regular.woff2
  Vazirmatn-Bold.woff2

Where to get them:
  https://github.com/rastikerdar/vazirmatn/releases
  (Vazirmatn is free under the SIL Open Font License 1.1 — safe for
  commercial use.)

The theme checks for Vazirmatn-Regular.woff2 on load. When the file is
present, assets/css/fonts.css registers the font faces and the whole site
uses Vazirmatn. When it is absent, the theme silently falls back to system
fonts (Tahoma, Segoe UI, Arial) and makes no external requests.

Optional extra weights (add to assets/css/fonts.css following the same
pattern): Vazirmatn-Medium.woff2, Vazirmatn-SemiBold.woff2.
