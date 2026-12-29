# Lawrence Jackson Lawn Service

The homepage at `/` and the public PHP routes serve the redesign. The `/redesign/` directory holds assets, the campaign template and preview entry points. Use the site root for production links.

## Local portfolio preview

Run the following from the repository root with Python 3 and PHP CLI installed.

```sh
python3 scripts/redesign-preview/build.py ../LJ-Portfolio.html
```

Open the resulting file directly in a browser. The builder reads the marketing templates and default content in a temporary directory. It embeds the fonts, photos and films. It never reads the application configuration, accounts or customer data.

The two demo forms only validate locally. Client login opens a fictional account. Visit changes stay in memory. The separate live login link, email and phone links leave the demo. Use the PHP site for real accounts and submissions.

## PHP integration

Configure the existing application in a development environment with a test database and mail transport. Run `php -S 127.0.0.1:8080 -t public router.php` from the repository root and open `http://127.0.0.1:8080/`.

| Route | Behavior |
| --- | --- |
| `/` | Campaign homepage with an accessible pause control and service links |
| `/services` | Published service cards and questions, with the existing service defaults as a fallback |
| `/about` | Original mowing reel and published timeline items |
| `/contact` | Published contact information, allowlisted service preselection and multipart quote requests |
| `/careers` | Openings from admin settings and an application form using the existing jobs table |
| `/auth/login` | Existing authentication, password recovery and registration routes, with the usual role-based dashboard redirects |
| `/client/dashboard.php` | Client-specific appointments, history and properties |
| `/mobile/` | Field PWA with an offline shell |

The public routes use the existing controllers and the specific published block types above. The homepage copy and advertised starting prices remain in the static campaign file. Update those when published rates change. The quote handler needs the existing PHPMailer and SMTP configuration. It attaches validated PHP temporary uploads and only sends a customer acknowledgment after the office notification succeeds.

## Media and identity

The 720p riding loop uses a Seedance 2.6 Flash render based on Lawrence’s riding stance and two-wheeled sulky. Exposure is stabilized, and an eight-frame overlap blends the cut. The 4.67-second file plays at 0.75× for a 6.22-second loop. Reduced motion keeps the graded first frame and static service links. The pause control stops the loop and scrolling links.

The overhead campaign art and Central West End estate image are generated illustrations based on Lawrence’s footage. They do not document customer properties. The separate 11.7-second silent reel uses three cropped, graded cuts from the original November 2025 recording and plays at its original speed.

The Arch crest, riverfront illustration, Anton and DM Sans are served locally. The included licenses cover the fonts. Admin, client, authentication and field screens share `portal.css`. Bump the mobile service worker cache version when changing assets in its install list. API requests stay outside the cache.


## Production release

Keep server-specific configuration, Apache rules, uploaded files and installed libraries intact. Back up deployed files privately and verify the backup before switching releases. Never upload the self-contained demo, Git history or a server backup. Deploy new assets and PHP dependencies first, then the updated controllers and portal pages. Replace the service worker after its cached resources and the root homepage last. Check clean routes, login and password recovery, the field app shell, video range requests and mobile navigation. Use a test environment for form submissions.

On the LJ host, the account root routes requests internally to `public/` and serves `auth/` and `admin/` separately. The root Apache configuration belongs to the host. Preserve it during deployments, including the HTTPS redirect for the LJ domain after the certificate validation and CGI exceptions. The PHP handlers, account configuration and delivery settings must stay out of this repository. The repository tag `archive/pre-redesign-20261228` identifies the old source baseline. Use the private pre-launch snapshot for an exact production rollback.
