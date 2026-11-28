# Field and Vine Website

The theme and supporting code for field-vine.com, a WordPress site hosted on WP Engine. Pages, text and photos live in WordPress and are edited there; this repository holds the code.

## Layout

- `wp-content/themes/field-and-vine/`: the block theme, started from Twenty Twenty-Five.
- `wp-content/mu-plugins/field-and-vine-site.php` and `wp-content/mu-plugins/field-and-vine-site/`: the site plugin, which holds what belongs to the site rather than its design, so content and site functions don't depend on the theme. The `.php` file loads the folder.
- `wp-content/mu-plugins/field-and-vine-development-application-password-header.php`: a must-use plugin for Development that lets an application password pass the environment's password protection.
- `.github/workflows/`: the pull request check and the deploys.

## Site plugin

### Projects and Listings

Two entry types, edited in the block editor and through the REST API by anyone who can edit posts, including Editors:

| | Projects | Listings |
|---|---|---|
| Address | `/our-work/<public-name>/` | `/available/<public-name>/` |
| REST API | `/wp-json/wp/v2/projects` | `/wp-json/wp/v2/listings` |
| Post type | `fv_project` | `fv_listing` |
| `fv_type` | `new-home`, `remodel` or `commercial` | `home`, `lot` or `planned-home` |
| `fv_status` | `finished` or `under-construction` | `available`, `under-construction` or `not-yet-started` |
| Facts | `fv_setting`, `fv_completed`, `fv_style` | `fv_setting`, `fv_size` |

Both are flat, with no archive page, since Our Work and Available are pages. The fields are post meta, in each entry's `meta` in the REST API and in the editor's "Project details" or "Listing details" panel; an empty choice field is unset. An entry's **Order** (`menu_order`) sets its place in its gallery, lowest first, so a gallery's Query Loop orders by `menu_order`. The title is the public name, the excerpt is the card's line and the featured image is the card's photo.

### A home for sale

A finished home for sale is entered twice:

1. A **Listing** of type Home, which is its page under Available.
2. A **Project** with the same public name, whose **For sale under** field (`fv_listing`, the Listing's ID) names that Listing.

While the Listing is published, the Project's Our Work card links to the Listing, and a visit to the Project's own address is redirected there (302). When the home sells, fill in the Project's page, then unpublish the Listing, and the Project links to its own page again. A redirect from the Listing's address to the Project's keeps old links working.

### Site details

An administrator sets the company's contact details under **Settings → Site details**: the office address, its directions link, the phone number, the email address, the builder's license number, the office's map coordinates and their directions link, and social links. The repository is public, so these live in WordPress, never in its files.

The theme reads them with `field_and_vine_site_detail( $key )`, or in block markup through the block binding source `field-and-vine/site-details` with `{"key": "<key>"}`. Besides the stored keys, it gives `address` (one line), `phone_url` (`tel:`), `email_url` (`mailto:`) and `coordinates` (in the form "42.1234° N, 85.1234° W").

### For the theme

- `field_and_vine_entry_facts( $post )`: an entry's facts row, each field that has a value, in order, with its label.
- `field_and_vine_entry_field( $key, $post )`: one field as the site shows it; choices show their labels.
- `field_and_vine_project_listing( $post )`: the published Listing a Project's home is for sale under, if any.
- The block binding source `field-and-vine/entry`, with `{"key": "fv_setting"}` and the like, shows that field of the block's post.

### Search, Analytics and structured data

- **Search titles and descriptions:** The SEO Framework's per-entry title and description, the post meta `_genesis_title` and `_genesis_description`, are readable and writable in the REST API's `meta` for pages, posts, Projects and Listings, by whoever can edit the entry.
- **Google Analytics:** the tag is output on Production only, with the measurement ID set under Settings → Site details. Development outputs nothing, whatever is set.
- **Structured data:** every public page carries one JSON-LD block describing the company as a home builder (`GeneralContractor`), with its service area and the site details' contact details. It is the site's one source of business structured data; The SEO Framework is configured around it.

## Deploys

- A pull request runs a PHP and JavaScript syntax check, which uses no secrets.
- A merge to `main` deploys the site plugin, the Development application password plugin and the theme to Development through the `development` environment.
- A published release deploys the site plugin and the theme to Production through the `production` environment, after its required reviewer approves.

Each deploy writes only the files this repository holds and clears the site caches. The theme folder and the site plugin's folder on the server are kept identical to the repository's, so a file removed from either here is removed there. The must-use plugin files directly in `mu-plugins` are written one by one and nothing else in `wp-content` is removed, so renaming or removing one of those files leaves the old file on the server, to delete by hand. A Production deploy stops if the release's commit is not on `main`; the reviewer still confirms that the release points at `main` before approving.

Each GitHub environment holds its own settings: the WP Engine environment name (variable `WPE_ENV`), the site address (variable `SITE_URL`) and a deploy key (secret `WPE_SSHG_KEY_PRIVATE`) belonging to a WP Engine user that can reach only that environment.

## What stays out

This repository is public. Client names, street addresses, account identifiers and secret values never go in its files, commit messages or pull request descriptions. The theme reads contact details from WordPress.
