# Changelog

## v1.25.0

- News for apps: `/api/core/v1/news/preferences`, `/news/stories`, `/news/article/{id}` and `/news/image/{key}` give PlainShow OS the same stories, articles and choices as the News page, with a sign-in token and the dashboard right.

## v1.24.1

- The floating glass on phones bends what is behind it, and the service switcher is clear glass (kit 1.16.1).

## v1.24.0

- A new phone layout (kit 1.16): the top bar is only its buttons, floating as glass, and the tab bar is a floating glass pill; both slide away while you scroll down. The menu fits the visible screen and closes with a tap beside it, a swipe, Esc or its X.
- The menu on phones can be closed again (it is the kit's drawer now).

## v1.23.2

- The sidebar and the content move together: the sidebar grows and shrinks in its frame while the content changes size at the same speed (kit 1.15.2).

## v1.23.1

- The folded sidebar is remembered from the first moment on every site, opens at once, and shows only icons when folded; the glass costs less to draw (kit 1.15.1).

## v1.23.0

- Calmer glass: no sheen or bright rim, and the inner panels are solid again; on computers the sidebar floats and folds to a rail of icons that opens when you point at it (kit 1.15).

## v1.22.0

- Liquid glass: frames, bars, menus and buttons are clear glass with a light rim; in Chrome and Edge what is behind bends around their edges (kit 1.14).
- The account tabs, the design studio's toolbar, the permissions bar and the Assistant's prompt are the same glass.

## v1.21.0

- The line under the Assistant's dots tells what it is really doing, as it happens: reading your request, then each thing it does ("Getting the weather", "Adding it to your calendar"), and "Checking what was done" only when it checks. The dots form the matching icon.

## v1.20.2

- Fixed: opening the Assistant could make its next answer take 40 seconds longer. The warm-up loaded the model's saved instructions even when the model already held them, and when no saved copy existed yet, the failed load emptied the model, which then read everything again. Now only a freshly started model loads them.

## v1.20.1

- "Weather tomorrow", "Vädret imorgon" and the like show tomorrow's forecast for your home place, instead of looking for a place called "tomorrow".

## v1.20.0

- Ask the Assistant about the weather on another day ("Hur blir vädret imorgon i Lund?", "weather on friday") and it shows that day's forecast: the day in short and its hours as far as the forecast reaches. "Och imorgon?" right after the weather keeps the same place.
- The Assistant appears only on servers where it is installed (the installer marks it in the platform file).

## v1.19.2

- Fixed: the Assistant's working dots stopped on their very first frame (since v1.18.0), so they never showed and answers waited for the safety net. They work again from the start.

## v1.19.1

- The Assistant always shows its answer, within moments, even when the working dots fail; a fault while drawing them can no longer leave the page waiting.
- The working dots are clearly visible again: a solid core with a soft glow.

## v1.19.0

- Design studio: widgets stay exactly where you put them, empty rows above them included; nothing is pulled up any more. While you move or resize one, the widgets in its way step down, and go back to their places when the way is free again. Resizing can push the widgets below down too, instead of stopping at them.

## v1.18.1

- The Assistant widget one row high has its text and send button on one centred line.

## v1.18.0

- The Assistant is a task manager first: widgets answer most requests on their own, quicker, and it only writes when words help (after it changes something, to ask, for small talk, or when you ask it to sum up). A reply naming a number that is not in what was shown is dropped.
- The model runs at the lowest priority, so the sites always go first, and it keeps the instructions it has read on disk: opening the Assistant no longer keeps the processor busy for a minute.
- The Assistant widget is only a field to write in, with the send button in its lower corner; no title, no box inside the box.
- The working dots circle once at the start, then turn from one icon straight into the next, with a softer glow.

## v1.17.6

- "Good morning!" and other English greetings get an English answer, and replies stay closer to what was shown.

## v1.17.5

- The Assistant keeps its replies to one or two sentences, and answers greetings and thanks more naturally.

## v1.17.4

- The Assistant's reply speaks only of this request, never repeating the one before.
- "Hur blir vädret?" right after the news shows the weather again.

## v1.17.3

- A thank-you or greeting is never taken as the name of a new calendar.
- Asking about the news shows the stories here; the news page opens only when you ask to open it.

## v1.17.2

- The Assistant's replies use only what was really done this time: no example sentences copied, no weather or news carried over from earlier messages, and no stray Chinese characters.
- A greeting or a thank-you is answered straight away, without planning first.

## v1.17.1

- The Assistant answers faster: it reads shorter notes from earlier in the window and only the headlines of the news, and no longer writes text it throws away.
- "Sammanfatta min dag" always brings the weather too, also right after the news.

## v1.17.0

- The Assistant answers in its own words. After doing what you asked, it checks what was really saved against what you said, fixes a missed time on the spot, and replies under the cards, in the language you wrote in. It now runs a larger model (Qwen3-1.7B), so answers take a little longer and read much better.
- It can sum up: the weather, the news, or your whole day ("Sammanfatta min dag" gives your schedule, the weather and the news with a short summary).
- "What do I have today?" shows the day as a timeline widget, with the event going on now marked.
- It can make a new calendar or task list ("Make a new calendar called Gym"), and asks for the name when none is given.
- It follows on from what you said before in the same window ("i Sverige då?" after the news), and a reloaded page starts afresh, so an old question no longer catches a new request.
- When it writes a message, the glowing dots form the actual letters before the text appears.
- "Tjenare" and other requests no longer hit "That was a lot at once": each kind of request now has its own limit, instead of the weather, news and Assistant pages sharing one.

## v1.16.3

- The Assistant widget is a plain input box without its own gradient ring. Like every widget, it gets a border only when you choose one in its settings.

## v1.16.2

- The Assistant's dots and answers get the full height of the page.

## v1.16.1

- The Assistant fills the page again while it works and answers, so the dots and the answer have their space.

## v1.16.0

- The Assistant works as a drone show: glowing dots in the theme colour gather into a grid, wheel round and form icons, then fly into the exact shape of the answer, which takes their place.
- Answers are widgets in the dashboard's own look; several events become one schedule, several tasks one list.
- The work and the answer sit a little above the middle of the screen, and the page no longer scrolls unless an answer is taller than the screen. No icon inside the prompt.
- Events keep the place you name ("på Bergsbrunnagatan 15"); a house number is never taken for a time.
- The Assistant widget is just the prompt, one row tall or more; from two rows its name sits inside the box.

## v1.15.5

- No suggestions under the Assistant's prompt for now.

## v1.15.4

- The Assistant's start page has just the logo, the greeting and the prompt.

## v1.15.3

- The Assistant's icon is a chevron in a square.

## v1.15.2

- The Assistant wakes its model as the page opens, so the first answer after a quiet while comes as fast as the rest.
- Only the page behind the Assistant goes soft; the sidebar stays sharp.

## v1.15.1

- The Composer is now the Assistant, at /assistant (the old address belongs to Web), with a robot icon that shows everywhere.

## v1.15.0

- The Composer: tell PlainShow what to do, in English, Swedish or Dutch, and it does it: add, move and remove calendar events, add tasks, share a file with someone, show the weather for a place, show or open the news, open a LaTeX document or any app. It answers with cards (an event, a task, the weather widget, news, a file), now and then a few words or a question, and takes you to a page when you asked to go somewhere. Not a chat: the newest answer replaces the last.
- It runs on this server with a small language model that starts when asked and sleeps after half an hour of quiet. What was asked is kept for seven days.
- A Composer widget for the dashboard opens the Composer with what you typed.
- News can be opened at a section, a search or a story from a link.

## v1.14.1

- The backdrop's light is as gentle in every theme colour as in orange (kit 1.13.1).

## v1.14.0

- Theme colours: the Design studio has a Theme section to choose PlainShow's colour (orange, teal, indigo, red or yellow) and light or dark, with a preview. The colour is kept on the account and set for every PlainShow site; buttons, links, rings, gradients, the logo and the backdrop follow it (kit 1.13).
- Bree Serif for titles, and dark grey text in the light theme instead of black.
- The design tokens show the real gradient frame, the five text greys and Bree Serif. A widget's "Theme colour" border follows the chosen colour.

## v1.13.0

- PlainShow runs on any domain: every address comes from the platform file the installer writes (kit 1.12). Only the apps installed on this server are registered and listed in Updates.
- Deploys and Updates use this server's PHP-FPM, web server and web user, and install the front end's packages when they change, so they work on any Linux.
- `php artisan plainshow:admin` creates an administrator, for the installer's first account.
- Updates runs LaTeX's database migrations.

## v1.12.0

- Weather has its own icons, one for every kind of weather and by night too: sun and cloud for partly cloudy, two drops for light rain, more for rain and heavy rain, snow, sleet, fog and thunder.
- Swiping between your places in the Weather app works every time, not only once.
- Clouds in the sky are soft puffs of different shapes. The map behind the place has no marker.
- The radar shows the rain sharper, at full size, and draws each hour with much less work.
- Lighter on the graphics card: the clouds, fog and News glows look the same without a blur redone on every frame, the sky stops while the radar covers it, and News's glows stop while an article or the settings cover them.

## v1.11.2

- News on phones and tablets: the search icon, Top news and Local, and settings fit on one row. The reader, the settings and the setup cover the whole screen from the top, so an article opens where you see it, the page behind stays still, and no square corners lie over the frame.

## v1.11.1

- Page headings are a real frame with its inner panel; the main page's heading has the orange ring around the panel, as on widgets (kit 1.11.1).

## v1.11.0

- Account: one head for your account and your groups (you, with your picture and role, and a button to change the picture), with tabs under it: Profile, Security, API tokens and Groups, each only for those who may use it. Account and Groups have left the sidebar.
- Page headings sit in a frame of their own (kit 1.11).
- News: Top news and Local sit beside the search. On phones the search is an icon on the left, the edition in the middle and settings on the right. A headline above "More" keeps small corners. The reader's right column scrolls on its own.
- Weather app: swipe the top of the page to go to the next or previous place. Top story: swipe for the next or previous story.

## v1.10.2

- Administration is at /administration (/admin leads there). An old rule on the server sent /admin to PlainShow Web; it is gone, but browsers remember it, hence the new address.
- Server widget: when its bars do not all fit, as many as fit show and the rest scroll, one bar at a time.

## v1.10.1

- On phones the bar at the bottom is Home, News and Weather. Groups and Account are in the menu.

## v1.10.0

- Administration: one page for the admin area, with a card per part you may open (accounts, services, permissions, updates, audit log) and a figure on each. It is in the account menu for people who may use it; the sidebar no longer lists the admin pages. The admin pages have tabs to move between them.
- The API page is gone: Account, API tokens now says how to use a token, with each service's address and what it can do.

## v1.9.2

- Design studio: widgets rise as high as they can and close the gaps, also on the dashboard itself; a widget pushed aside while another is moved goes back when it passes.
- Design studio: while an edge is dragged, a light stand-in with the widget's name and size follows the pointer exactly, and the widget is drawn at its new size when let go. No more lag or freezing.

## v1.9.1

- Design studio: moving a widget works on a full dashboard; it pushes the others aside. Sizing still stops at the neighbours.
- Design studio: sizing follows the pointer smoothly; the widget's contents keep their size until the edge is let go.
- Design studio: the phone screen fits its widgets.
- Widget settings: choices are segmented buttons, on and off and the things to show are switches in rows.

## v1.9.0

- Design studio rebuilt: the dashboard itself at full size, with a bar on top: Desktop or Phone, the widgets in menus by kind (Dashboard, News, Weather, then each service), and for admins the dashboard being edited (yours, or a role's default). No light and dark switch and no text; the design tokens are behind the palette button.
- Free sizing: drag any edge of a widget (the orange bars on hover) to size it on a grid of twelve columns and rows of one unit. It snaps to the grid, never smaller than the widget allows, never wider than the page, and stops at its neighbours instead of pushing them. Drag a widget to move it.
- Phone layout: the phone follows the desktop (top to bottom, in one column) until you change it on the phone; then it is its own, and changing the desktop no longer changes it. "Follow desktop" makes it follow again. A phone can only change its own layout.
- Small widgets: at two or three columns and rows a widget has no title and shows only what matters: the clock, the temperature, the services as four icons, today and the next event, or the top story.
- News widgets: Headlines (a list, with or without pictures), Top story (the biggest stories over their pictures, turning every few seconds) and News strip (stories side by side). Each can show the top or the local edition, and a section.
- The system's own dashboard is now a greeting beside the weather, with the services and the top story under them.
- News: the headlines beside a section are rows like the widgets', as many as fit beside the feature, ending in a row to the section. The reader puts the article on a page of its own, with the source and links on the left and more to read on the right.

## v1.8.0

- News: the big title is gone; a bar of sections under the date (Front page, then your topics in your order) opens a topic as its own page, with a line that slides to the open one. Section headings on the front page open their section too.
- News: alerts from the authorities lead the page: VMA, SMHI's warnings when your town is inside the warned area, and Krisinformation (MSB) for your county or marked important. Alerts can be closed (a VMA cannot).
- News: the reader shows the whole article where the source publishes it openly (SVT, Sveriges Radio, BBC, The Guardian and others), else the summary.
- News: a new first-time setup, three short questions one at a time, where each topic is skip, show or more of it. What you want more of leads the front page and gets more room; the same choices are in the settings.
- News: the column of headlines no longer sits on its rule.
- Weather app: SMHI's warnings here and within 80 km, nearest first, each opening to its text; a warning over the place itself shows under the temperature. API: `/weather/warnings`.

## v1.7.0

- News: a news app in the dashboard, laid out like a paper. A lead story in large type, the next stories beside it, the latest headlines in a narrow column, then a section per topic with a feature and a column of headlines. Two editions: Top news and Local (SVT's regional desk for your county, and stories that name your town). Search on top, settings in the corner (town, topics, sources), a short setup the first time, and a reader with the story's summary and a link to the whole story.
- Sources are open RSS feeds, no keys: SVT, Sveriges Radio Ekot, DN, SvD, Dagens industri, Aftonbladet, Expressen, Sydsvenskan, BBC, The Guardian, Al Jazeera, NOS, Ars Technica and The Verge. Sweden comes first. Stories without a picture in their feed get the one their page shares. Pictures are passed through plainshow.se and kept for three days.
- News widget: the latest headlines with pictures; it expands into the News app.

## v1.6.2

- Weather app on phones: the report rows no longer run out of the frame (the hours strip widened everything to a whole day's width). Narrow screens get a thinner frame and rows that keep only what fits.

## v1.6.1

- Weather icons: one outline set that the icon font really has, so light rain, drizzle and snow show a symbol.
- Weather widgets show as many hours and days as fit at a readable size, so they no longer shrink on phones.
- Core apps on a computer fill the window below the top bar without the page scrolling; on phones and tablets they are normal pages with the usual margins.
- Weather app on phones and tablets: stacked hero, smaller hours you can swipe, figures two by two, compact hour and day rows, and a radar with its settings behind a button.
- Opening the Weather app from a widget: the widget's sky now grows smoothly into the app (a scaled copy instead of a resized one), its text fades as it grows, and the copy only fades once the app has drawn its own sky.

## v1.6.0

- Core apps: apps inside the dashboard itself, listed in the sidebar above Services. They open in the content area in one large frame, and their widgets have an expand button in the corner that grows the widget into the app. Weather is the first; News comes next.
- Weather app: the sky of the place behind everything, crossfading when you change place, with a quiet map of the place blended into the hero. Search on top, your places as dots beneath it, a heart to save a place and a blue house to make it home. The coming hours step one hour at a time; below, the weather now in figures and the full report by hour or by day.
- Home place: the weather widgets show your home unless a widget has a place of its own. A widget without any place asks for one and makes it your home.
- Rain radar tool: open the radar from a place and it fills the frame. Drag and zoom the map, choose one to six hours, play or scrub through them at three speeds, set how strong the rain shows, read the scale in mm/h, and point at the rain to see how hard it falls there (over Sweden). The radar widget opens straight into it.
- API: `/weather/radar` takes `hours` (1 to 6).

## v1.5.2

- Rain radar: the map is Esri's quiet grey canvas (the old map now asked for a key). The rain is drawn from the radar's own values in calm blues to violet, blended between radar cells so it is smooth, with the place names above it. Your place is a larger dot that no longer pulses.
- Weather: rain falls as single drops, more of them the harder it rains; snow falls as drifting flakes.

## v1.5.1

- Server is back to the bars from PlainShow Web, now with a dark look in the dark theme: a dark tint of each bar's colour instead of the pale track.

## v1.5.0

- Widgets were cleaned up. Lists hold a fixed number of rows. On a computer they scroll one row at a time like the notices on PlainShow Web, with the rounded corners following the rows on screen, and load more as you go. On a phone they show the first rows and how many more there are. Corners no longer break on phones.
- Welcome: centred, with the greeting and the clock in the same colour and size, and the date above.
- Server is now a list like the other widgets: processor, memory, storage, temperature and uptime, each row filled as far as it is used.
- Widget titles follow your language and can no longer be renamed.
- Gradient borders instead of the glow: orange, sunset, ocean, forest, violet or grey, as thick as on PlainShow Web.
- Calendar: a month view, alongside the list.
- New widgets: Weather (now, with a sky that follows the time of day and the weather), Forecast (the coming hours and seven days) and Rain radar (a map around you with the last two hours of rain). Set the place in the Design studio, or in the widget itself.
- Weather in the API: `/weather/places`, `/weather/forecast` and `/weather/radar`. Forecasts come from SMHI in the Nordic countries and Open-Meteo elsewhere; radar from SMHI over Sweden and RainViewer elsewhere.

## v1.4.2

- Background: large soft orange blobs that fade in, drift and fade out, lighting only the glyphs (kit 1.10).

## v1.4.1

- Groups: one card per row, in the same frames as the rest of PlainShow, tinted with the group's colour.
- New background: embers from orange to yellow that move away from the pointer, so you can chase them (kit 1.9).

## v1.4.0

- English, Dutch and Swedish: the browser's language by default, or chosen in the account menu (the choice follows you to every PlainShow site).
- The account menu is the same in every app: Account, the app's own items, Language, Theme, Sign out.
- Groups: your groups as cards; a card opens the group and who is in it; owners edit it from there (name and colour, people and their LaTeX access, owner, delete).
- Dashboard widgets from other services come in your language.

## v1.3.0

- While a part of PlainShow installs an update, its site shows an "updating" page that reloads by itself; the dashboard's Updates page carries on while the dashboard updates itself.
- Old versions are removed from the server once an update is live.
- New error pages (401, 403, 404, 429, 500, 503) on every PlainShow site.
- Kit 1.6. AGENTS.md for developers.

## 1.1.1

- Let dashboard widgets size to their content on phones; show all list rows and server gauges without filler rows.
- Distinguish Cloud access from an account that has actually been created.
- Grant Cloud and Web access only to people with linked accounts in those services.
- Use the PlainShow orange and a thicker border for dashboard profile pictures.

## 1.1.0

- Cloud widgets use PlainShow Cloud directly, without a separate Nextcloud connection.
- Cloud is managed through Updates, with the frontend's health endpoint checked after installation.
- Remove the Talk widget and preserve old Nextcloud connection records in a rollback archive.
- Use PlainShow Kit 1.4.

## 1.0.0

- Design studio at `/design`: drag widgets into place on a live preview at desktop, tablet or phone width in either theme; size, rename and give them a glow; save for yourself or, for admins, as a role's default. Tokens (type, colour, boxes) on their own tab.
- Notes, bookmarks and an updates widget for admins; extension widgets from Blog, LaTeX and Split.
- Permissions manager: the role matrix per service, and allows and denies for single people. Every change is audited.
- Updates: installed and latest versions of every part with changelogs; one-step installs that switch back by themselves when the health check fails; switching to any kept release.
- API: personal tokens on the account page, `plainshow.se/api/{service}/v1` for every service behind one token, and documentation at `plainshow.se/api`.
- Security: wildcard role rules no longer grant core's own capabilities (members could read the audit log).
- Outfit for text and Source Serif 4 for titles; the orange brand; page titles on the page.

## 0.1.0

- plainshow.se becomes the PlainShow dashboard. It signs in through login.plainshow.se like every other app.
- Widget dashboard: greeting, server health, services, recent activity, and admin widgets for accounts, service health and sign-in activity.
- One account page for the whole platform: profile and picture, password, two-factor with recovery codes, sign out everywhere, and the Nextcloud and server account links.
- Administration: accounts (roles, status, server account, per-service access, password links), services (on and off, default access by role), and the audit log.
- Extension registry built from manifests, with the permissions model shared with login through plainshow-kit.
- `/api/core/v1` with bearer tokens from login.
- `/design` specimen for choosing typefaces and checking the nested boxes.
