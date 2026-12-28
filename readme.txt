=== Webfactory Live Chat ===
Contributors: wearewebfactory
Tags: live chat, customer support
Requires at least: 6.6
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 1.0.0
License: GPL-2.0-or-later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Add live chat to your WordPress site with a widget ID. Answer visitors’ questions in Webfactory Messenger without editing your theme.

== Description ==

Give visitors a way to ask a question while they browse your site. Paste your widget ID into WordPress and a chat button appears on your public pages. You can read and reply to chats in Webfactory Messenger.

You’ll need a [Webfactory Live Chat account](https://www.webfactory.co.uk/livechat). A free plan is available. To switch the widget off, clear the widget ID and save your changes.

For help setting up the widget or using Messenger, visit [Webfactory Live Chat support](https://support.webfactory.co.uk/live-chat/getting-started-and-setup/getting-started-with-live-chat).

== Installation ==

1. In WordPress, go to **Plugins → Add Plugin**, search for **Webfactory Live Chat**, then install and activate it. If you already have the ZIP, use **Upload Plugin**.
2. In Webfactory Live Chat, go to **Settings → Install widget** and copy your widget ID. If the page shows a manual install snippet, copy the value next to `key` without the quotation marks.
3. In WordPress, open **Settings → Webfactory Live Chat**, paste the widget ID and save.
4. Open a public page on your site and check that the chat button appears. If you restrict the widget to approved domains in Live Chat, add your WordPress site's domain there.

If you previously added the widget manually, remove that embed when you switch to the plugin. Clear any page cache after changing the installation.

== Screenshots ==

1. A visitor opens Live Chat on an example WordPress site.
2. Paste your widget ID into Settings → Webfactory Live Chat and save your changes.
3. On a phone, the chat window fills the screen.

== External service ==

After you save a widget ID, visitors' browsers load the widget from `chatbox.webfactory.co.uk`. The widget sends the site origin, widget ID and a visitor identifier to Webfactory to load the right account and resume conversations. It can store identifiers in cookies and browser storage. Webfactory receives messages and any contact details visitors enter in the chat. The WordPress plugin stores the widget ID in WordPress. Conversations are held in Webfactory Live Chat.

* [Webfactory Live Chat](https://www.webfactory.co.uk/livechat)
* [Terms and conditions](https://www.webfactory.co.uk/terms)
* [Privacy and cookie policy](https://www.webfactory.co.uk/privacy-policy)

== Changelog ==

= 1.0.0 =
* Add the Webfactory Live Chat widget to WordPress using a widget ID.
