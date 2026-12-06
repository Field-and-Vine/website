# Field and Vine Website

The theme and supporting code for field-vine.com, a WordPress site hosted on WP Engine. Pages, text and photos live in WordPress and are edited there; this repository holds the code.

## Layout

- `wp-content/themes/field-and-vine/`: the block theme, which carries the site's design.
- `wp-content/mu-plugins/field-and-vine-site.php` and `wp-content/mu-plugins/field-and-vine-site/`: the site plugin, which holds what belongs to the site rather than its design, so content and site functions don't depend on the theme. The `.php` file loads the folder.
- `wp-content/mu-plugins/field-and-vine-development-application-password-header.php`: a must-use plugin for Development that lets an application password pass the environment's password protection.
- `.github/workflows/`: the pull request checks and the deploys.
- `scripts/minify-css.js`, `package.json` and `package-lock.json`: the tool that makes the theme's minified stylesheet. They aren't deployed.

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
| Location | `fv_location` | `fv_location` |
| Facts | `fv_setting`, `fv_completed`, `fv_style` | `fv_setting`, `fv_size` |

**Location** is the town or township shown above the entry's name, on its page and on its cards, such as "Texas Township". It is not in the facts row, which carries the fuller **Setting**, such as "Belle Meade, Texas Township". An entry with no Location shows no label above its name.

Both are flat, with no archive page, since Our Work and Available are pages, so the editor shows no Parent setting for them. The fields are post meta, in each entry's `meta` in the REST API and in the editor's "Project details" or "Listing details" panel; an empty choice field is unset. The panel's **Order** field writes the entry's `menu_order`, its place in its gallery: lower numbers come first, and entries with the same Order fall back to their titles. The title is the public name, the excerpt is the card's line (only the excerpt as written, never text taken from the page) and the featured image is the card's photo.

### Galleries

The theme's gallery patterns are Query Loops of Projects or Listings. The plugin orders every such Query Loop by Order, then title, and narrows it by keys the pattern sets in the block's `query` attribute:

- `fvType`: one type or a list, such as `["remodel","commercial"]`. A Project with no type counts as a new home.
- `fvSetting`: entries whose Setting contains this text, such as `"Belle Meade"`. It filters on Setting, not Location.

The editor's preview of a gallery shows the post type's entries without these filters; the site applies them. A card's tag comes from the binding key `fv_card_tag`: "Under construction" for a Project being built and a Listing's type (Home, Lot or Planned home). A finished Project carries no tag.

### A home for sale

A finished home for sale is entered twice:

1. A **Listing** of type Home, which is its page under Available.
2. A **Project** with the same public name, whose **For sale under** field (`fv_listing`, the Listing's ID) names that Listing.

While the Listing is published, the Project's Our Work card links to the Listing, and a visit to the Project's own address is redirected there (302). When the home sells, fill in the Project's page, then unpublish the Listing, and the Project links to its own page again. A redirect from the Listing's address to the Project's keeps old links working.

### Plans

A floor plan or site plan is marked as a plan on its media item: tick **Plan** in the image's details, in the Media Library or in the editor's media window when choosing an image or featured image. The mark is the attachment's post meta `fv_plan`, also in the REST API's `meta` for media (`/wp-json/wp/v2/media/<id>`). The theme shows a marked image whole, never cropped, wherever it appears: in a gallery, beside text and as a card's featured image. A new plan needs only the mark, no code change.

### Photo files

Every JPEG photo is delivered as WebP, at the same pixel width and height, and the JPEG as uploaded is kept as the media item's original (`includes/photo-files.php`). WordPress makes a photo's sizes when it is uploaded, and the plugin has it save them, and the full size, as WebP, so a new upload needs nothing more. Uploads in the block editor, whose sizes the browser may make, follow the same setting. WebP is saved at quality 82, the quality WordPress uses for JPEG, rather than WordPress's default of 86 for WebP, at which detailed photos come out about as large as the JPEGs they replace. The setting covers every WebP WordPress writes, including the sizes of a photo uploaded as WebP and the quality WordPress gives the browser for sizes it makes; other formats keep WordPress's own quality. Photos already in the media library get their WebP files, and a change of quality, when their sizes are made again from the originals with WP-CLI (`wp media regenerate`), which also makes any size added since, such as the theme's phone size. Regenerate without `--only-missing`, which skips sizes that already exist and so re-encodes nothing. PNG files, such as the Site Icon, stay PNG.

A page's saved content keeps the address a photo had when it was placed. As a page is shown, each image block is pointed at its media item's current file for the block's size, so pages keep their photos and their `srcset` when the files change.

### Site details

An administrator sets the company's contact details under **Settings → Site details**: the office address, its directions link, the phone number, the email address, the builder's license number, the office's map coordinates and their directions link, the Business Profile and listing links, and social links. The same page holds the Google Analytics measurement ID and the Inquiry Log web app's address and key. The repository is public, so these live in WordPress, never in its files.

The theme reads them with `field_and_vine_site_detail( $key )`, or in block markup through the block binding source `field-and-vine/site-details` with `{"key": "<key>"}`. Besides the stored keys, it gives `address` (one line), `phone_url` (`tel:`), `email_url` (`mailto:`) and `coordinates` (in the form "42.1234° N, 85.1234° W").

### For the theme

- `field_and_vine_entry_facts( $post )`: an entry's facts row, each field that has a value, in order, with its label.
- `field_and_vine_entry_field( $key, $post )`: one field as the site shows it; choices show their labels.
- `field_and_vine_project_listing( $post )`: the published Listing a Project's home is for sale under, if any.
- The block binding source `field-and-vine/entry`, with `{"key": "fv_location"}` and the like, shows that field of the block's post; `{"key": "fv_card_tag"}` shows the card's tag.
- `field_and_vine_entry_tag( $post )`: the tag a gallery card shows.
- `field_and_vine_is_plan( $attachment_id )`: whether a media item is marked as a plan.

### Contact form's Previous page

The contact form is a Fluent Forms form, built in wp-admin, with a hidden field named `previous_page`. The plugin's `assets/previous-page.js` fills it with the page the visitor came from, or leaves it empty for a direct visit. It runs in the visitor's browser, so each visitor sends their own previous page and the page cache never fixes one value into the page. It loads only on pages that show a form: Fluent Forms queues its submission script only where it renders one, and the plugin adds this script after it.

### Contact form's spam hold

Fluent Forms' honeypot and token checks, set in its global settings in wp-admin, refuse bots before anything is saved. What gets past them is mostly people pasting sales pitches and links, so the plugin holds a submission with a link for review (`includes/form-spam.php`), using Fluent Forms' hooks, since its own settings can't route notifications without its Pro version:

- **What's held:** a submission with an address starting `http:` or `https:`, or `www.`, in any case, in any field the visitor fills in except the email address. Hidden fields the page fills, such as Previous page, aren't checked.
- **Where it goes:** the entry is saved under **Spam** in the form's entries, with a log line saying why. An administrator who finds a real inquiry there changes its status; nothing is sent again.
- **Its notification:** still goes to the form's recipients at once, under the subject "Held as possible spam: website message from" and the name, opening with a note saying why it was held and not to open its links unless they know the sender. Everything else arrives under the form's own subject.
- **The form token** lasts a day rather than Fluent Forms' hour. The browser asks for it when the visitor starts the form and never renews it, so a visitor who took more than an hour to write would otherwise be refused.

The visitor sees the same confirmation either way.

### Contact form's Inquiry Log

Each contact form submission is sent to the Inquiry Log, the company's record of submissions kept to measure the website: a Google Sheet that a company Apps Script web app fills, one row per request (`includes/inquiry-log.php`). The contact form is the form with the `heard_about` field; other forms send nothing.

- **What's sent:** only the log's fields and the environment, in the web app's request:

  | Request field | From |
  |---|---|
  | `environment` | `production` on Production, where WP Engine's `PWP_NAME` is `fieldandvine`, and `development` everywhere else |
  | `dateReceived` | The day the form was sent, in Eastern time |
  | `planning` | The field named `planning`, for the question "What are you planning?". Add the question to the form under that name; until then it is sent empty |
  | `heardAbout` | "How did you hear about us?" (`heard_about`) |
  | `pageCameFrom` | The site's page the visitor reached the form from, from Previous page (`previous_page`), as a path such as `/our-work/`, without the part after `?` or `#`. When they came from another site or straight to the form, it is the page the form is on, from Sent from (`sent_from`) |
  | `buildWhere` | "Where would you like to build?" (`build_location`), as typed |
  | `heldAsPossibleSpam` | Whether the spam hold held it |

  Answers are trimmed and cut to the web app's 1,000 characters. The name, email address, phone number and message never leave the site; they stay in the form's entry and its notification.
- **When:** after the entry is saved, from WP-Cron in a request of its own, so the form answers no slower and its notification goes out whether or not the web app answers. Finishing the visitor's answer and sending after it in the same request doesn't work on WP Engine, whose servers hold the answer until PHP has finished. The plugin asks WordPress to start WP-Cron straight away, with the same short request WordPress uses on any page load; if that doesn't get through, the next request WordPress runs starts it. Where the site runs WP-Cron from the server instead (`DISABLE_WP_CRON`), the send waits for that run.
- **Repeats:** a request is sent again only when nothing can have been written: the web app answered `busy`, or wasn't reached (its address couldn't be found or connected to). The repeats come 5 minutes, 30 minutes and 2 hours later, through WP-Cron, whose scheduled sends carry no key. Any other outcome, such as a refusal, a time-out after connecting or an answer the web app doesn't give, isn't repeated, so a row is never added twice. Each of these, and a submission sent while the address or key isn't set, writes a line starting `Field and Vine Site, Inquiry Log:` to the PHP error log, without the key or any answer.
- **The address and key:** held in WordPress on each environment, under Settings → Site details → **Inquiry Log**, which only an administrator can open, as the options `field_and_vine_inquiry_log_web_app_url` and `field_and_vine_inquiry_log_key`. They are the web app's Script Properties `INQUIRY_LOG_WEB_APP_URL` and `INQUIRY_LOG_KEY`, and the page labels them with those names. Production and Development hold the same two values, since each works out its environment itself, so a copy between them changes nothing. The key is never shown again once saved, nor given in the REST API. Leave the address empty to send nothing.

To set them, or to put in a new key after it is replaced:

1. In the Apps Script project *Inquiry Log*, signed in as the account that holds it, open **Project Settings → Script Properties** and copy `INQUIRY_LOG_WEB_APP_URL`.
2. On Production, as an administrator, open **Settings → Site details**, paste it into **Web app address (INQUIRY_LOG_WEB_APP_URL)**, then copy `INQUIRY_LOG_KEY` from Script Properties the same way and paste it into **Key (INQUIRY_LOG_KEY)**. Choose **Save Changes**.
3. Do the same on Development.

Copy the key only from Script Properties into the page, never into an email, a chat or a file.

### Search, Analytics and structured data

- **Search titles and descriptions:** The SEO Framework's per-entry title and description, the post meta `_genesis_title` and `_genesis_description`, are readable and writable in the REST API's `meta` for pages, posts, Projects and Listings, by whoever can edit the entry.
- **404 title:** the 404 page's browser title is "Page Not Found | Field and Vine", as the Website Page Copy sets it. The page has no share title, since The SEO Framework outputs no `og:title` on a 404 page. The SEO Framework has no setting for it, so the plugin gives it whole through The SEO Framework's 404 title filter and keeps the site's name from being added to it again.
- **Google Analytics:** the tag is output on Production only, with the measurement ID set under Settings → Site details. Development outputs nothing, whatever is set. The page head sets up `gtag()` and queues the page view, so it, and any event the page sends early, such as a form's `generate_lead`, waits in the data layer from the start. Google's script is added only once the page has finished loading, at the browser's next idle moment and at most two seconds later, so it doesn't compete with the page's first render; it then sends what is queued. A visit that leaves before the page has finished loading isn't counted. Wherever the tag is output, each contact form submission that succeeds sends it one event named `generate_lead`, with no parameters, which the monthly website report counts as the form's submissions; a held submission counts, since the visitor sees the same confirmation. `assets/form-event.js` listens for Fluent Forms' browser event `fluentform_submission_success` on the document, which fires once per submission. Fluent Forms also fires jQuery events of the same name, and the script listens for none of them, so nothing is counted twice. A submission that fails fires only `fluentform_submission_failed`, and nothing is sent. The script loads only on pages that show a form.
- **Structured data:** every public page carries one JSON-LD block describing the company as a home builder (`GeneralContractor`), with its service area, the site details' contact details, its legal name and alternate names, and `sameAs` links to the Business Profile and each corrected listing (Settings → Site details' Business Profile and listings, then its social links). The alternate names are the spellings Client Relationships' Online Presence Standards list, "Field + Vine" among them as the logo's form on the building sign, set in `includes/structured-data.php`. It is the site's one source of business structured data; The SEO Framework is configured around it.

## Theme

The theme carries Client Relationships' Screen Brand Standards and Website Design Standards, with the site prototype as the design reference. Pages, Projects and Listings are built in the editor from its patterns; their text and photos live in WordPress.

### Stylesheet

`style.css` is the stylesheet to edit. Pages load `style.min.css`, the same rules without comments or spaces, made by `scripts/minify-css.js` with clean-css at level 1, which never merges or reorders rules; the editor and WordPress's theme details read `style.css`. After changing `style.css`, run `npm ci` once, then `npm run build:css`, and commit both files. The pull request check fails when `style.min.css` doesn't match `style.css`. If `style.min.css` is missing, pages load `style.css`.

### Tokens and fonts

`theme.json` holds the design tokens: the brand palette and its shades, the type sizes, the spacing steps (8, 16, 24, 40 and 56px), section spacing that scales from 56 to 80px with screen width, content up to 1200px wide and side margins of 20 to 64px. The editor offers only these colors and sizes. Neighboring sections on the same background share one gap.

The fonts are served from `assets/fonts/`, so no page loads a font from Google or any other outside server. Every page preloads Newsreader Titles, the font of its main heading, so it loads alongside the stylesheet. They are converted to WOFF2 from the static instances in company-library's brand fonts, with their licenses beside them:

- Manrope at 400, 500 and 700, so bold text uses the real bold face.
- Newsreader's Titles cut (optical size 28), as "Newsreader Titles", for the display heading and page titles: every `h1`.
- Newsreader's Headings cut (optical size 18), as "Newsreader Headings", for section headings and smaller headings, including card titles, and the other Newsreader text: numbers, the opening strip's links and client quotes.

### Header and footer

- **Header:** the Secondary logo linking to Home, the menu (Our Work, How We Build, Available, Belle Meade, About) and the Contact button, with no phone number. Its border runs the full width of the screen, and its row sits on the content's edges, the content being up to 1200px wide within the page's side margins: the logo's artwork starts on the content's left edge and the Contact button ends on its right edge (120px from each side at 1440px), so the logo shares one left edge with every section and with Home's opening panel. The theme gives the header's and footer's logo images a width and height, the block's width and the height the SVG's shape gives it, so the page keeps their space while they load. Wider than phones the logo's file is 226px wide, so its artwork is 200px, the minimum there; phones show it at 193px, an artwork of 171px. The file keeps clear space around its artwork, which a negative margin cancels at every width, including the two-row header below 375px and the compact phone header. The current page's menu link is underlined and marked for screen readers, including Contact in the open menu; a Project counts as Our Work and a Listing as Available. The Contact button is marked for screen readers on the Contact page but takes no underline, and keeps its keyboard focus outline. The header never wraps and no label in it breaks: below 1180px, before the full menu runs short of room, the menu folds into its "Menu" button. The folded menu, which covers the header when open, ends with Contact and opens in place, without sliding or fading in; a menu taller than the screen scrolls, and the page behind it stays where it was. The header sticks to the top of the screen, below WordPress's admin bar when signed in; on phones the admin bar scrolls away and the header sticks to the very top.
- **Compact phone header:** from 375px to 600px wide the header is one 60px row, so it takes less of the screen while it stays at the top. The logo, Menu and Contact keep their sizes: the logo's artwork is 171px wide, above the phone minimum of 170px, and starts on the page's left edge, and Menu and Contact are 44px tall. The row needs 373px, so on narrower phones the logo and Menu share the first row and Contact sits on a second, at the right, 105px in all. Neither shows the phone number. A link to part of a page, and keyboard focus, stop clear of the header, 40px below it on phones and 112px from the top of the screen on wider screens. The clearance is `scroll-margin-top` on everything below the header, because scroll padding on the page would also scroll the page whenever focus moved into the header or its open menu. Marketing accepted the compact header on November 29, 2026, after checking it on a phone, and the Website Design Standards' Header pattern records it.
- **Footer:** the charcoal footer in four parts: the brand block, with the logo, description and the office's map coordinates; the Explore links to each menu page; the Office and Contact details; and the bottom line. Its side margins are the page's, and its spacing keeps to the spacing steps. The columns start 56px below the footer's top.
  - **Brand block:** the logo's file keeps clear space around its artwork, which negative margins cancel, so the artwork lines up with the text below it and the tops of the column labels, and the description sits 24px below the artwork. The coordinates sit 16px below the description, as plain text.
  - **Explore:** the five menu pages as one list, without Contact, which the header's button and the Contact details cover. On screens used with a mouse (`hover: hover` and `pointer: fine`) each link's line is 32px from the next and its target 32px tall; on touch screens they are 44px, so each keeps a 44px tap target. The custom property `--fv-tap` sets both.
  - **Office and Contact:** Office holds the address, on two lines and linking to the directions link in Site details, and "Visits by appointment"; Contact holds the phone number and email address. The two groups sit 24px apart, with no dividers. These are the footer's own classes (`fv-footer-details` and `fv-footer-group`), so the Contact page's details (`fv-contact-details` and `fv-detail`) keep their own look.
  - **Labels:** Explore, Office and Contact are headings set as labels, each 8px above its first line.
  - **Tap targets:** every footer link but the logo, and every link in the Contact page's details, is a 44px tap target, apart from the Explore links with a mouse. Its padding makes up the height and an equal negative margin takes it back, so the target reaches around the text without adding space between lines.
  - **Bottom line:** the copyright with the current year, "Builder's license #" with the number from Site details, and Privacy, left-aligned on one line with a thin vertical divider line between each.
  - **Wider than 760px:** three columns starting on the same top line: the brand block from the content's left edge, up to 340px wide; Explore centered on the page; and the Office and Contact details ending on the content's right edge, their lines unwrapped. The outer columns share the room left equally, so Explore stays centered while both fit; when one needs more, it takes it and Explore moves aside, always 40px from each neighbor.
  - **Up to 760px:** the brand block runs the full content width. Below it Explore and the Office and Contact details sit side by side as two equal columns splitting the content width, 16px apart, Explore on the left, each starting with its label on the same top line. The 16px gap keeps the details' longest line, "Visits by appointment", on one line at 360px, where each column is 152px. Below 360px wide the two columns stack into one, Explore above the details. The bottom line's three items stack on the left edge, 24px apart, without divider lines.
  - **Social links:** the footer has none until the site has social profiles. To add a row of icons beneath Contact, add a Group with the class `fv-social-links` as the last block of the Contact group (`fv-footer-contact`) in `patterns/footer.php`, and set the profiles under Settings → Site details. `field_and_vine_render_social_links()` in `inc/blocks.php` fills the group from Site details, one link per profile, and leaves it out when none is set; it names each link by its network, such as "Instagram". For icons, add each network's icon from Marketing's approved artwork to `assets/images/` and have that function show it inside the link, keeping the network's name as the link's accessible name, such as with `aria-label`. `style.css` already sets the row 16px below the email address, its icons 16px apart, and each link is a 44px tap target.

### Site icon

The browser tab shows the brand's tab icon, `assets/images/tab-icon.svg`, a copy of company-library's `departments/client_relationships/brand/assets/logos/icon/Field_Vine_Icon_Tab.svg`: the three trees in ivory on a charcoal rounded square, drawn for tab size. `inc/setup.php` serves it whatever Site Icon is set in WordPress: each page's head lists the SVG, which browsers that read SVG icons choose, the 32px PNG for the rest and the 180px PNG for Apple devices, and WordPress's own requests for the site icon, including `/favicon.ico`, get the PNG made at the nearest size at least that large (`tab-icon-32.png`, `-180`, `-192` and `-512`). The PNGs are rendered from the SVG with transparent corners; when the artwork changes, copy the new SVG here and render them again at the same sizes.

### Contact details in the design

The footer and the contact pattern show the company's contact details through the block binding source `field-and-vine/site-links`, built from Settings → Site details when a page is shown, so a change there reaches every page, including pages already built. Its keys are `phone_link`, `email_link`, `address_lines`, `address_link` (the address on two lines, linking to directions), `directions_link`, `coordinates` (plain text), `license_line` ("Builder's license #" and the number) and `copyright`. A paragraph whose detail is not set is left out.

### Components

`style.css` holds the components and states: filled and outline buttons, form fields with their labels above, cards (the block style **Card** on a Group), labels (**Label** on a Paragraph), arrow links (**Arrow link** on a Paragraph), tags, hover underlines and colors, the current-page underline and the keyboard focus outline, each in its light and charcoal form.

- **Hover** color changes, including an underline appearing, fade over 250ms. For visitors who ask their device for reduced motion, nothing moves: no transitions, animations or smooth scrolling.

- **Buttons** keep their label on one line.
- **Tags** sit on a card's photo. A tag set directly in a section, such as a Project page's "Under construction", starts at the content width's edge.
- **Labels** are the **Label** style on a Paragraph, or on a Heading where the label names a section, such as "The setting" on a Project page, so it stays a heading in the page's structure.
- **Photo captions** on a Project's or Listing's photos, such as "Concept plan", are tags on the photo's top-left corner: charcoal on ivory with their own border, readable whatever the photo behind them.
- **Plans**, images marked as plans (see [Plans](#plans)), show whole within their frame on an ivory ground with 16px around them, never cropped; on a Project or Listing page the frame has a thin border.
- **Card text** in a photo card starts at the top of the card's body, below its photo, so a row's labels and titles line up and a longer title makes its card, and the row, taller. Text beside a photo, or in a text card beside photo cards, centers vertically when it is shorter, as the photo-and-text split, the listing rows and text cards set out.
- **A card with no photo yet**, such as a planned home before its rendering, keeps an empty space of the photo's shape, with its tag where a photo card's sits, so its text lines up with the photo cards beside it. Adding a featured image turns it into a photo card.
- **Text cards**, work shown without a photo such as a commercial buildout, are cards with the class `fv-text-card`: a white card with no empty photo space, which takes the height its row's photo cards set, with its text centered vertically in it. A text card takes a slot in its row like a photo card: in a group with the class `fv-card-set`, a Query Loop's cards (`fv-query-contents`) and the text cards after it share one grid.
- **Card galleries** (`inc/card-gallery.php`): a Query Loop whose Post Template carries the class `fv-card-gallery`, such as Our Work's custom homes and Belle Meade's homes, sets its cards in rows sharing one three-column grid. The gallery opens with a large card across two columns on the left and two stacked cards in the third; rows of three then alternate with the same group set the other way round, the large card on the right. The first card of each group in Order is its large card. Leftover cards run two to a row at the end, so every row is full; when one card would be left alone, the last four run two to a row. Cards in a row share one photo height, and the large card's photo fills the height of the two stacked beside it. Each card's place depends on how many there are, so it is written on the card as the page is shown. On tablets the cards run two to a row, with the first card, and a last card that would be alone, across the row; on phones they run in one column.
- **Listing rows** (`fv-listings`): one card to a row, its image down the left side and its text on the right, in a list that runs the content width, with the "Nothing listed that fits?" text card as the last row. Text shorter than the image centers vertically beside it; when the text, with the card's padding, is taller, the image starts at the top. At 860px and narrower the image stacks above the text. A listing with no image yet, such as lots not yet photographed, is a text card taking its full row at every width: no empty image space, with its type tag above its text. Adding a featured image turns it back into a listing row.
- **Full card rows:** a three-column card grid, such as a band of numbered cards (`fv-grid-3`) or a Query Loop's plain card grid, and a card set (`fv-card-set`, `inc/card-rows.php`) hold at most three cards to a row with every row full. Leftover cards are set as a gallery's are: the last two run two to a row, or the last four when one card would be left alone, so four cards, such as About's values, run two to a row. A grid's own cards are counted in `style.css`; a card set's, which sit at two levels, are marked as the page is shown. On tablets the cards run two to a row, and a last card that would be alone takes the whole row; on phones they run in one column. A grid of client quotes keeps its own columns.
- **Section headers** set the numbered label and heading on the left and the short line, when there is one, on the right, lined up at the bottom, with a thin divider between the row and the content below it. A long heading wraps within its column, and the line keeps its place beside it. At 860px and narrower the line stacks below the heading. When the content below is one vertical column of rows, the numbered stages (`fv-stages`) or the listing rows (`fv-listings`), the line sits under the heading at every width, close to the rows. A header with nothing below it, such as Contact's "Where we build", draws no divider.
- **Card padding** is 24px on phones and grows with screen width to 40px on wide screens (`card-padding` in `theme.json`), on every card: photo and text cards, numbered cards, the closing invitation and the form's card.
- **Arrow links** are 44px tall tap targets at every width. The link's padding makes up the height and an equal negative margin takes it back, so the text around it stays where it was.
- **Footer links** are 44px tap targets, and the Explore links 32px with a mouse, as [Header and footer](#header-and-footer) describes.

### Contact form

The Contact page's form is a Fluent Forms form set to **Inherit Theme Style**, and `style.css` gives it the Screen Brand Standards' form fields, buttons and states: labels above white fields, the filled Send button with its hover, the keyboard focus outline, field errors and the confirmation that replaces the form once it is sent. Neither of Fluent Forms' public stylesheets loads (`inc/forms.php`): its default look is turned off with its `fluentform/load_default_public` filter, and its layout stylesheet is taken out, with the few rules of it the form uses carried in `style.css`. A new kind of field added to the form in wp-admin may need styling here.

- **Errors:** every field with an error shows it the same way: a charcoal border, drawn 2px wide inside the field, and its message directly below the field in charcoal small text after a "!" mark, so color alone carries no meaning, as the Screen Brand Standards' form fields set. Each field's message is its own instruction, set on the field in the form's settings in wp-admin (a field's error message, with **Global** off); the Website Page Copy gives the wording. The Email field has two: its required message and its **Validate Email** message, for an address that isn't valid, both set to the email instruction.
- **No browser bubbles:** `assets/js/form.js` sets `novalidate` on every Fluent Forms form once the page loads, so the browser's own validation stays off. Fluent Forms has no `fluentform/form_attributes` filter to add it on the server, so the served page doesn't carry it. Without it, the browser stops a send with a malformed email address and shows its own bubble, and the field's message never appears. Fluent Forms still checks every field in the visitor's browser before sending and again on the server.
- **First error in sight:** when a send fails, `assets/js/form.js` brings the first field with an error into view below the sticky header before Fluent Forms scrolls to it, since Fluent Forms' own scroll leaves it under the header.
- **Spam trap:** the honeypot field (`.ff-hpsf-container`) is hidden from people at every width.
- **The form's card** keeps no empty photo space, unlike other cards without a photo.

### Patterns

| Pattern | Use |
|---|---|
| Opening | Home only, a full-screen opening: the header, the opening and its charcoal strip of three numbered links fill the first screen together at every size (in `svh`, which ignores phones' browser bars), so a visitor lands on the photo, the panel and the strip. Each visit shows one photo from a set, as [Opening photos](#opening-photos) describes, filling the opening with a centered crop. On desktop the ivory panel sits centered vertically over the photo, its left edge on the content's left edge in line with the logo, 44% of the photo's width with 30px inside, and at least tall enough to cover a fifth of the photo; its heading is 50px, stepping down only where the panel is too narrow. The panel starts with the heading. The strip's charcoal band runs the full width of the screen, and its three links sit on the content grid's three columns, with the card grids' 24px gap, each link's text starting on its column's left edge and its arrow 8px after its title. Each link's panel reaches halfway into the gaps beside it, where the dividers sit, and the whole panel is the link. On tablets and phones the panel runs the full width above the strip, the photo fills the space above it, and the strip's links are compact 44px rows. On a screen too short for the panel and the strip, the opening grows rather than cutting anything off. The heading sets in three or four balanced lines; words joined by a non-breaking space, such as "Greater&nbsp;Kalamazoo", stay on one line, and on the narrowest phones the heading steps just under the display size so they fit. |
| Page intro | A page's label, main heading and one line, for pages that don't open with a photo-and-text split carrying their title. The heading and line sit in the photo-and-text split's two columns, lined up at the bottom, and stack where the split stacks; on Contact the line sits under the heading at every width. When content follows the intro directly, as on Our Work, Available, About, Contact and Privacy, the section header's thin divider sits 16px below the intro and the content starts 24px below it. Otherwise 40px separates the intro from what follows. |
| Numbered section heading | A number and label, the section heading and a line beside it, lined up at the bottom. |
| Text with a section header | A numbered section header and its divider, then a paragraph and a link at reading width, with no photo, such as How We Build's "Where you start". |
| Cards: one large beside two | Static cards, each photo and line editable. |
| Cards: three-column grid | Static cards in three columns, every row full (see Full card rows in [Components](#components)). |
| Numbered cards on warm ivory | Numbered cards on a warm ivory band, in rows of at most three with every row full (see Full card rows in [Components](#components)), each a white card with its number above its 24px title, set apart by space with no divider between them. On phones they become plain rows separated by dividers. |
| Where we build on charcoal | The places we build beside a photo; its section is the opening strip's "Where we build" target. Below 1100px the photo stacks above the places, so each place's label stays on one line. |
| Photo panel on charcoal | A photo with a label, heading, line and link. |
| Numbered stages on charcoal | Numbered steps as text, one stage to a row: the number and title together in a left column about a third of the content width, and the paragraph to the right, at most 640px wide, with a divider between stages. The section header's line sits under its heading. The section header's divider is the only line above the first stage, which starts 24px below it, as content does below any section header. At 860px and narrower the paragraph sits below the title. The band ends with its link. |
| Photo and text, Text and photo | A photo on one side and text on the other. Text shorter than the photo is centered beside it; when the text is taller, the photo starts at the top of the row. A split that opens a page, holding its main heading (the title split), such as the openings of Belle Meade and How We Build and the 404 page, sets its photo across two of the three columns of the content grid and its text, the label, title and intro line, in the third, so the photo lines up with a card gallery's large card; it keeps the 3:2 frame, and at 900px and narrower the photo stacks above the text. A title split takes no divider below it. How We Build's is set the other way round (Text and photo), its photo on the right, opposite Building on the water's. |
| Our work, first three | Home's run of work: the first three custom homes in Order, as a card gallery's opening group, a large card beside two stacked cards on the three-column grid. |
| Our Work gallery | Custom homes in Order, as one card gallery (see [Components](#components)). |
| Remodels and commercial band | Remodels and commercial work in Order, on warm ivory, with any text card in the same rows, and an invitation. |
| Available listings | Listings in Order with their type tags, as listing rows, followed by the "Nothing listed that fits?" card as the last row. |
| Homes in Belle Meade | Projects whose Setting names Belle Meade, in Order, as one card gallery (see [Components](#components)). |
| Neighborhood map | The illustrative Belle Meade plan, `assets/images/belle-meade-map.svg`, in a white frame with the card's border, in a section with the anchor `lot-map`, which the page's "View the lot map" link goes to. The theme gives the image the plan's width and height, read from the SVG, so the page keeps its space while it loads. On phones the plan keeps its lot numbers readable and scrolls sideways in its frame, with a "Swipe sideways to see the whole plan" cue below it. |
| Project gallery, Listing gallery | One Gallery of the entry's photos, followed by its facts row from its details. The page shows the first photo as the wide lead, the facts row directly below it, then the rest of the photos with the story after their first row, as [Entry photos](#entry-photos) describes. With no photos yet, the gallery is left out and the facts row follows the entry's name. |
| Project story, Listing story | "The setting" and "The home", or what the property offers, each a level-2 heading in the Label style with its text below. It has no photo of its own: the page sets it beside a gallery photo, as [Entry photos](#entry-photos) describes. For commercial work, "The home" becomes "The building". |
| Client quotes on charcoal | Three short quotes. The opening quotation mark comes before a quote's first paragraph only. |
| Text | A heading and paragraphs at reading width, such as for Privacy. |
| Contact: form and details | The form's card beside the contact details, Call, Email and Office, each a label over its lines with a thin divider between them, below the page intro's divider with no section-label row. The card holds the form's place until the contact form is added; the [Contact form](#contact-form) section describes the form's look. |
| Closing invitation | A card inviting the reader to get in touch, ending with the Contact us button. The phone number and email address are in the footer. |

### Opening photos

Home's opening shows one photo from a set of three to five, chosen on each visit. The set is the Gallery block (class `fv-opening-photos`) in Home's opening, so photos are added, removed and reordered in the editor like any gallery; the photos and their alt text come from the media library. Pages are cached whole, so the choice is made in the visitor's browser (`inc/opening.php`): the page carries the set and an empty image, and a small script right after the image picks a photo and fills it in before the browser first paints it, so no other photo shows first, on cached pages too. Where the browser can remember it, the photo it showed last isn't picked again next time. Without the script, the set's first photo shows. A set of one photo shows that photo.

### Content not yet available

Text in square brackets, such as "[Quote]" or "[Credit, with agreement]", is a placeholder for the owners to fill in, as the Website Page Copy's conventions set. It stays in the editor and is left out of the page (`inc/placeholders.php`):

- Within a line, the placeholder is taken out and the rest stays.
- A line, heading, quote or entry field, such as a facts row's "Completed", that holds only placeholders is left out.
- A section, card or other group whose content, besides its label and heading, is only placeholders is left out whole.

Square brackets are kept for placeholders, so text meant to show never uses them.

### Entry photos

A Project's or Listing's photos are kept as one Gallery, so editors add and order them in one place, and `inc/galleries.php` lays them out as the page is shown, from each photo's own width and height, so a new photo takes its place without anyone marking it:

- **Lead:** the first photo, across the content width at 2:1 (4:3 on phones), with the facts row directly below it.
- **Rows:** the rest sit in landscape pairs (4:3 slots), portrait pairs (photos taller than wide, in 3:4 slots) and full-width photos (16:9), all across the content width on one center line. Each photo pairs with the next photo of the same shape, and rows come in the order of their first photo, so the gallery otherwise keeps the editor's order. Below the story, after every two rows of pairs, the next landscape photo runs the full width; the count starts after the story's row, portrait pairs count as rows, and a full-width photo always follows a landscape pair, so when the second of the two rows is a portrait pair, the next landscape pair comes first. A landscape photo without a partner runs the full width.
- **Narrow photos:** a photo narrower than 1600px, the Website Design Standards' full-width minimum, measured by its media item's width, never runs full width (`FIELD_AND_VINE_FULL_WIDTH_MIN`). When a full-width photo is due and the next landscape photo is narrow, it pairs with the next landscape photo instead, and the count isn't reset, so the next landscape photo wide enough runs full width. A narrow landscape photo or a portrait left without a partner, which the standards avoid in choosing each gallery, keeps its own slot, centered.
- **Slots:** each photo's figure is its slot: it runs its column's full width and takes the slot's shape from it, and the photo, inside its button once the larger view's script runs, fills it exactly, out of the flow. The gallery's rows stack in one column that doesn't wrap, so each row has its full width before its height is set. A row is therefore exactly as tall as its slots at every width, with a phone upright or held sideways, whatever height WordPress's gallery rules would give an image.
- **Story:** the entry's story section (the Project story or Listing story pattern) follows the gallery's first row, as a photo-and-text split: the next landscape photo in the gallery's order after that row on the left, in a 3:2 frame, and the story on the right. When no landscape photo follows the first row, the story comes first, beside the gallery's first landscape photo, with no row before it, as on the Belle Meade Sunroom Addition. When the gallery has no landscape photo after the lead, the story stands on its own after the first row, or after the facts row when there are no photos after the lead. A story that holds only placeholders is left out and takes no photo. The story stays a section of its own in the editor; as the page is shown, `inc/galleries.php` moves it into the photos section, and the gallery shows as two Gallery blocks, before and after it. An image placed in the story itself isn't shown.
- **Sizes:** each photo gets a `sizes` attribute for the width it shows at, so the browser loads a file large enough for it. On phones the gallery's photos after the lead load a 560px-wide file (the image size `fv-phone-gallery`), which a 3x phone screen still fills at the size they show, in place of the 768px one; desktops keep their files. Only these photos offer the phone file: the lead, the photo beside the story, which runs the full width on phones, Home's opening, cards and other photos beside text never load it. Marketing accepted the phone files on November 29, 2026, as the Website Design Standards' Photo Size records.
- **Sizes between WordPress's own:** every photo is also made at 360, 680 and 1152px wide (`FIELD_AND_VINE_PHOTO_SIZES`), which WordPress offers in each photo's `srcset`, so a phone loads a file close to the width it shows: 360px for a photo in a pair on a phone of up to about 2x density, 680px for a photo across a phone's content width at up to about 1.8x, and 1152px for the same photo on a 3x phone. A card's photo, on screens up to 600px wide, gets a `sizes` condition for the content width it runs, widened by the share a photo wider than its 4:3 frame is cropped by. Photos already in the media library get these sizes when their missing sizes are made, through the REST API (`POST /wp-json/wp/v2/media/<id>/post-process` with `action=create-image-subsizes`, which any user who can edit the media item may send) or WP-CLI's `wp media regenerate --only-missing`; until then the `srcset` leaves them out.
- **Larger view:** tapping or clicking a photo (`assets/js/gallery.js`, loaded on Project and Listing pages) opens the complete photo, uncropped, as large as the screen allows, on ivory, with its caption, "Photo 3 of 14", Close, Previous and Next. The arrow keys and a sideways swipe move between photos, Escape closes it, and closing returns focus to the photo that opened it. Each photo is a button with the keyboard focus outline. On a phone turned sideways, a screen wider than tall and at most 500px tall, the photo takes the whole screen, and the count and Close overlay it along its top edge and Previous and Next along its bottom edge, each on its own ivory ground so its text keeps its contrast over any photo; the buttons stay 44px tall, a focused button's outline sits between two thin ivory rings, and a caption sits in the middle of the top edge. In portrait and on wider screens the photo sits between the controls. Nothing in it moves or animates, and the buttons' hover color change is off for visitors who ask for reduced motion. Without the script the photos show as they are.

The map is a copy of company-library's `departments/client_relationships/website/resources/Belle_Meade_Map.svg`, the one maintained file; a change to the map is made there and copied here unchanged.

Patterns use addresses relative to the site's root, such as `/contact/`, so pages built on Development keep working when the site is copied to Production.

### Templates

- **Page** (`page.html`, also `index.html`): the header, the page's content and the footer, for pages built from the patterns.
- **Project** (`single-fv_project.html`) and **Listing** (`single-fv_listing.html`): the entry's Location as its label and its name, then its content. A Project under construction also carries the "Under construction" tag above them.
- **404** (`404.html`, built from the Not found pattern, `patterns/not-found.php`): "Lot 404", a title split with the Lot 404 illustration, `assets/images/lot-404.svg`, across two columns, and the label, the two-line heading (each sentence its own balanced line), its line and two links in the third: "Take me home", a filled button to Home, and "See places to build", an arrow link to Available. The illustration is a copy of company-library's `departments/client_relationships/website/resources/Lot_404.svg`, the web version Marketing maintains from its original; a change is made there and copied here unchanged. It isn't animated, and its alt text describes the scene. The page has no closing invitation; its links do that job.

A new Project opens in the editor with the Project gallery, Project story and Closing invitation, and a new Listing with the Listing gallery, Listing story and Closing invitation.

## Deploys

- A pull request runs a PHP and JavaScript syntax check, which uses no secrets.
- A merge to `main` deploys the site plugin, the Development application password plugin and the theme to Development through the `development` environment.
- A published release deploys the site plugin and the theme to Production through the `production` environment, after its required reviewer approves.

Each deploy writes only the files this repository holds and clears the site caches. The theme folder and the site plugin's folder on the server are kept identical to the repository's, so a file removed from either here is removed there. The must-use plugin files directly in `mu-plugins` are written one by one and nothing else in `wp-content` is removed, so renaming or removing one of those files leaves the old file on the server, to delete by hand. A Production deploy stops if the release's commit is not on `main`; the reviewer still confirms that the release points at `main` before approving.

Each GitHub environment holds its own settings: the WP Engine environment name (variable `WPE_ENV`), the site address (variable `SITE_URL`) and a deploy key (secret `WPE_SSHG_KEY_PRIVATE`) belonging to a WP Engine user that can reach only that environment.

## What stays out

This repository is public. Client names, street addresses, account identifiers and secret values never go in its files, commit messages or pull request descriptions. The theme reads contact details from WordPress.
