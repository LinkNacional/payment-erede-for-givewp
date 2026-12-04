=== Rede Itaú Checkout for GiveWP ===
Contributors: linknacional
Donate link: https://www.linknacional.com.br/wordpress/plugins/
Tags: payment, donation, credit, debit, card
Requires at least: 6.9
Requires PHP: 8.1
Tested up to: 7.1
Stable tag: 2.0.12
License: GPLv3 or later
License URI: http://www.gnu.org/licenses/gpl-3.0.html

Credit and debit card payment using E-Rede

== Description ==

Introducing the [Rede Itaú Checkout for GiveWP](https://www.linknacional.com.br/wordpress/givewp/) plugin – your seamless solution for securely processing credit and debit card payments within your [WordPress](https://www.linknacional.com.br/wordpress/)-powered fundraising efforts. This robust plugin extends the functionality of [GiveWP](https://www.linknacional.com.br/wordpress/givewp/), the leading donations management plugin, by seamlessly integrating E-Rede API as a trusted payment method.

Key Features:

1. **Effortless Integration**: This plugin effortlessly integrates E-Rede's powerful payment processing capabilities into your [GiveWP](https://www.linknacional.com.br/wordpress/givewp/) donation forms, providing your supporters with a convenient and secure payment option.

2. **Secure Transactions**: Ensure peace of mind for your donors with E-Rede's robust security measures, safeguarding every transaction and protecting sensitive cardholder data.

3. **User-Friendly Setup**: Setting up E-Rede as a payment gateway for your [GiveWP](https://www.linknacional.com.br/wordpress/givewp/) forms is quick: the gateway has its own settings tab inside [GiveWP](https://www.linknacional.com.br/wordpress/givewp/), with the fields needed for your E-Rede credentials.

4. **Seamless Donation Experience**: Donors can now contribute seamlessly, choosing from a range of payment methods including credit and debit cards. The plugin provides a smooth and familiar checkout experience.

Give your donors the convenience and security they deserve while seamlessly managing your fundraising efforts with the [Rede Itaú Checkout for GiveWP](https://www.linknacional.com.br/wordpress/givewp/) plugin. Elevate your online donations experience and watch your fundraising campaigns thrive.

**Dependencies**

The [Rede Itaú Checkout for GiveWP](https://www.linknacional.com.br/wordpress/givewp/) plugin is dependent on [GiveWP](https://www.linknacional.com.br/wordpress/givewp/), so make sure it is installed and properly configured.

This plugin requires an active [E-Rede account](https://developer.userede.com.br/) for payment processing.  
It connects to the E-Rede API for transaction processing:  
- **Production:** `https://api.userede.com.br/erede/v2/transactions`  
- **Sandbox:** `https://sandbox-erede.useredecloud.com.br/v2/transactions`

**Third party APIs usage**
This plugin is a payment method, it uses the [E-Rede account](https://developer.userede.com.br/) API for credit and debit card payment processing. See the [privacy policy](https://www.itau.com.br/privacidade/politica-de-privacidade-e-cookies) and [terms of use](https://developer.userede.com.br/files/termos/politica_privacidade_rede_2024.pdf).

**User instructions**

1. Go to [GiveWP](https://www.linknacional.com.br/wordpress/givewp/) settings menu;

2. Search for the 'Payment gateways' tab;

3. Activate the credit or debit card payment method for your donation forms;

4. Save;

5. Go to the E-Rede API - Credit card or E-Rede API - Debit card 3DS tab;

6. Fill the form with your E-Rede credentials;

7. Save.

== Installation ==

1. Upload `payment-gateway-e-rede-for-givewp.zip` to the `/wp-content/plugins/` directory;
2. Activate the plugin through the 'Plugins' menu in [WordPress](https://www.linknacional.com.br/wordpress/).

== Frequently Asked Questions ==

= How can I get my E-Rede production credentials? =

To get your E-Rede production credentials you will need to follow [this guide](https://developer.userede.com.br/e-rede#documentacao-credenciamento).

== Screenshots ==

1. Credit card checkout form.
2. Debit card checkout form.

== Changelog ==
= 2.0.12 =
**04/12/2026**
* Debit gateway now treats return code `00` as approval, keeping `200` for legacy responses.

= 2.0.11 =
**03/12/2026**
* Rename to Rede Itaú Checkout for GiveWP;
* Show 3DS in the credit card gateway label;
* Point GiveWP and WordPress mentions to Link Nacional pages;
* Update minimum versions: PHP 8.1 and WordPress 6.9;
* Source strings moved to English and full pt_BR translation;
* Add readme-pt_BR.po for readme translation;
* Build: PHP 8.1 in CI and translation files out of the package;
* Update development dependencies to fix known vulnerabilities.

= 2.0.10 =
**03/06/2026**
* Addition of new banners.

= 2.0.9 =
**12/03/2026**
* Inclusion of new icons and banners.

= 2.0.8 =
**16/01/2026**
* REST API route adjustment for E-Rede.

= 2.0.7 =
**14/01/2026**
* Change request logic for v2 route.

= 2.0.6 =
**18/08/2025**
* Update debug.

= 2.0.5 =
**15/05/2025**
* Remove plugin updater.

= 2.0.4 =
**03/04/2025**
* Fix WordPress guidelines.

= 2.0.3 =
**07/03/2025**
* Fix WordPress guidelines.

= 2.0.2 =
**07/01/2025**
* Changed log functionality.

= 2.0.1 =
**10/10/2024**
* Add link to view logs;
* Fix donation status;

= 2.0.0 =
**14/05/2024**
* Added compatibility with GiveWP 3.0.0 template.
* General plugin optimizations.
* Addition of 3DS 2.0 for credit card payments.

= 1.0.2 =
**22/09/2023**
* Fix a bug in translation.

= 1.0.1 =
**20/09/2023**
* Fix a bug with front-end inputs.

= 1.0.0 =
**04/09/2023**
* Plugin launch.

== Upgrade Notice ==

= 2.0.12 =
* Debit gateway now accepts return code 00 as approval.

= 2.0.11 =
* Plugin renamed to Rede Itaú Checkout for GiveWP.

= 1.0.0 =
* Plugin launch.
