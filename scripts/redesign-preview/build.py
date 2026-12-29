"""Build a self-contained, non-submitting portfolio demo from the PHP views."""

import argparse
import base64
import mimetypes
from pathlib import Path
import re
import shutil
import subprocess
import tempfile

HERE = Path(__file__).resolve().parent
ROOT = HERE.parents[1]
WEB = ROOT / "public" / "redesign"
PAGES = ("about", "services", "contact", "careers")


def render_pages():
    # Never load application credentials, customer records or mail libraries.
    with tempfile.TemporaryDirectory() as scratch:
        stage = Path(scratch)
        (stage / "public/redesign").mkdir(parents=True)
        (stage / "includes/partials").mkdir(parents=True)
        shutil.copytree(ROOT / "includes/redesign", stage / "includes/redesign")
        for name in ("security", "headers", "auth", "email", "content", "settings",
                     "partials/meta-tags", "partials/content-renderer"):
            (stage / f"includes/{name}.php").write_text("<?php\n")
        (stage / "includes/config.php").write_text("""<?php
define('BASE_URL', '');
function get_settings($keys, $defaults) { return $defaults; }
function get_csrf_token() { return ''; }
function get_page_sections() { return []; }
""")
        for page in PAGES:
            for base in ("public", "public/redesign"):
                filename = Path(base) / (page + ".php")
                shutil.copy(ROOT / filename, stage / filename)
            code = f'$_SERVER["REQUEST_METHOD"]="GET"; require "public/redesign/{page}.php";'
            doc = subprocess.check_output(["php", "-r", code], cwd=stage, text=True)
            body = re.search('<main class="inside">(.*?)</main>', doc, re.S)[1]
            body = re.sub(r'<form [^>]*>', lambda match:
                          '<form class="sheet" method="dialog" autocomplete="off" ' +
                          re.search('id="[^"]+"', match[0])[0] +
                          '><small>Portfolio demo · Sample details only</small>', body)
            body = re.sub('<input type="hidden"[^>]*>', '', body)
            body = re.sub('autocomplete="(?!off)[^"]+"', 'autocomplete="off"', body)
            body = body.replace('Get my free quote →', 'Preview request →')
            body = body.replace('Submit application →', 'Preview application →')
            # Keep the homepage anchors unique and reuse the original film.
            body = body.replace('<article id="', '<article id="offer-')
            body = body.replace('poster="lawrence.webp" src="route.mp4"', 'data-reel')
            yield f'<main class="inside" hidden id="view-{page}">{body}</main>'


def data_uri(name):
    file = WEB / name
    mime = mimetypes.guess_type(name)[0]
    return f"data:{mime};base64," + base64.b64encode(file.read_bytes()).decode()


def build():
    html = (WEB / "index.html").read_text().replace('<main>', '<main id="front">')
    styles = [WEB / "style.css", WEB / "pages.css", HERE / "demo.css"]
    css = "\n".join(path.read_text() for path in styles)
    html = html.replace('<link rel="stylesheet" href="style.css" />', f'<style>{css}</style>')
    for name in ("nav.js", "script.js"):
        html = html.replace(f'<script src="{name}"></script>',
                            '<script>' + (WEB / name).read_text() + '</script>')
    pages = ''.join(render_pages()) + (HERE / "demo.html").read_text()
    html = html.replace('<footer>', pages + '<footer>')
    html = html.replace('href="login.php"', 'href="#/login"')
    html = html.replace('href="index.html#area"', 'href="#area"')
    html = html.replace('href="contact.php#form"', 'href="#/contact/quote"')
    html = re.sub(r'href="(services|careers|about|contact)\.php(?:\?service=([a-z-]+))?(?:#form)?"',
                  lambda m: 'href="#/' + m[1] + ('/' + m[2] if m[2] else '') + '"', html)
    html = html.replace('</body>', '<script>' + (HERE / 'demo.js').read_text() + '</script></body>')
    # Large photos appear in several views. Keep one embedded copy per photo.
    html = html.replace('<img src="central-west-end.webp" alt=""', '<img data-estate alt=""')
    html = html.replace('url(central-west-end.webp)', 'var(--estate-photo)')
    html = html.replace('url(daylight.webp)', 'var(--daylight-photo)')
    html = html.replace('<style>', '<style>:root{--daylight-photo:url(daylight.webp)}', 1)
    for name in ('arch-draw.svg', 'crest.svg', 'mark.svg', 'riverfront.svg', '1.ttf', '2.ttf', '5.ttf',
                 'daylight.webp', 'central-west-end.webp', 'lawrence.webp', 'route.mp4',
                 'sulky-daylight.mp4', '../assets/images/hero-lawn.jpg'):
        html = html.replace(name, data_uri(name))
    if (html.count('method="dialog"') != 2 or 'method="post"' in html or
            'name="csrf_token"' in html or '<script src=' in html or
            '<link rel="stylesheet"' in html or 'id="front"' not in html):
        raise ValueError("Check preview templates before distributing this file.")
    licenses = '\n'.join((WEB / name).read_text() for name in ('anton-license.txt', 'dmsans-license.txt'))
    return html.replace('</head>', f'<!--\n{licenses}\n-->\n</head>')


if __name__ == '__main__':
    parser = argparse.ArgumentParser(description=__doc__)
    parser.add_argument('destination', type=Path)
    path = parser.parse_args().destination
    if path.suffix.lower() != '.html' or ROOT in path.resolve().parents:
        parser.error('Choose a .html file outside the repository.')
    path.write_text(build(), encoding="utf-8")
    print(f"Built {path} ({path.stat().st_size / 1e6:.1f} MB)")
