# Virak Cloud Reseller WHMCS Module

A WHMCS provisioning module for [Virak Cloud](https://virakcloud.com) that enables resellers to provision and manage virtual machine instances directly from their billing system.

## Features

* **Instance Management**: Provision instances with configurable options for flavor, image, and network
* **Power Controls**: Start, stop, and reboot instances from admin and client areas
* **Snapshot Support**: Create and manage instance snapshots
* **Modern UI**: Responsive interface with copy-to-clipboard functionality
* **Multi-language**: English and Persian language support

## Installation

1. Copy the module files to `modules/servers/virakcloudreseller/` in your WHMCS installation
2. In WHMCS admin, go to **System Settings → Servers** and click **Add New Server**
3. Select **Virak Cloud Reseller** as the server type and configure:
   * **Hostname**: `public-api.virakcloud.com`
   * **Password**: Your Virak Cloud API token
   * **Secure**: Yes
4. Create a product and assign the Virak Cloud Reseller module to it
5. Configure the module settings and configurable options as needed

## Requirements

* WHMCS 7.0 or higher
* PHP 7.4 or higher
* cURL, JSON, and OpenSSL extensions

## License

MIT License - see LICENSE file for details.

## Support

Visit [Virak Cloud](https://virakcloud.com) for support and documentation.