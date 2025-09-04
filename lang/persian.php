<?php
/**
 * Persian language file for VirakCloud Reseller module
 * 
 * @package VirakCloudReseller
 */

// Prevent direct access
if (!defined("WHMCS")) {
    die("This file cannot be accessed directly");
}

// Module name
$_LANG['virakcloudreseller']['moduleName'] = 'ویراک کلود ریسلر';

// Client area
$_LANG['virakcloudreseller']['clientarea_heading'] = 'اطلاعات سرور';
$_LANG['virakcloudreseller']['clientarea_subtitle'] = 'مدیریت نمونه سرور ابری شما';
$_LANG['virakcloudreseller']['clientArea']['title'] = 'مدیریت سرور ابری';
$_LANG['virakcloudreseller']['clientArea']['overview'] = 'نمای کلی';
$_LANG['virakcloudreseller']['clientArea']['controls'] = 'کنترل‌ها';
$_LANG['virakcloudreseller']['clientArea']['details'] = 'جزئیات';
$_LANG['virakcloudreseller']['clientArea']['settings'] = 'تنظیمات';
$_LANG['virakcloudreseller']['clientArea']['networking'] = 'شبکه';

// Instance Status
$_LANG['virakcloudreseller']['instance_status'] = 'وضعیت نمونه';
$_LANG['virakcloudreseller']['status'] = 'وضعیت';
$_LANG['virakcloudreseller']['name'] = 'نام';
$_LANG['virakcloudreseller']['operating_system'] = 'سیستم عامل';
$_LANG['virakcloudreseller']['location'] = 'مکان';
$_LANG['virakcloudreseller']['plan'] = 'پلن';
$_LANG['virakcloudreseller']['created'] = 'ایجاد شده';
$_LANG['virakcloudreseller']['running'] = 'در حال اجرا';
$_LANG['virakcloudreseller']['stopped'] = 'متوقف';
$_LANG['virakcloudreseller']['unknown'] = 'نامشخص';

// Access Information
$_LANG['virakcloudreseller']['access_information'] = 'اطلاعات دسترسی';
$_LANG['virakcloudreseller']['username'] = 'نام کاربری';
$_LANG['virakcloudreseller']['password'] = 'رمز عبور';
$_LANG['virakcloudreseller']['no_access_info'] = 'اطلاعات دسترسی موجود نیست';

// Network Information
$_LANG['virakcloudreseller']['network_information'] = 'اطلاعات شبکه';
$_LANG['virakcloudreseller']['network'] = 'شبکه';
$_LANG['virakcloudreseller']['public_network'] = 'شبکه عمومی';
$_LANG['virakcloudreseller']['default'] = 'پیش‌فرض';
$_LANG['virakcloudreseller']['ipv4_address'] = 'آدرس IPv4';
$_LANG['virakcloudreseller']['ipv6_address'] = 'آدرس IPv6';
$_LANG['virakcloudreseller']['mac_address'] = 'آدرس MAC';
$_LANG['virakcloudreseller']['no_network_info'] = 'اطلاعات شبکه موجود نیست';

// Hardware Specifications
$_LANG['virakcloudreseller']['hardware_specifications'] = 'مشخصات سخت‌افزاری';
$_LANG['virakcloudreseller']['cpu'] = 'پردازنده';
$_LANG['virakcloudreseller']['memory'] = 'حافظه';
$_LANG['virakcloudreseller']['disk'] = 'دیسک';
$_LANG['virakcloudreseller']['network_rate'] = 'شبکه';
$_LANG['virakcloudreseller']['cores'] = 'هسته';
$_LANG['virakcloudreseller']['gb'] = 'گیگابایت';
$_LANG['virakcloudreseller']['mbps'] = 'مگابیت بر ثانیه';
$_LANG['virakcloudreseller']['no_hardware_info'] = 'مشخصات سخت‌افزاری موجود نیست';

// Actions
$_LANG['virakcloudreseller']['actions'] = 'عملیات';
$_LANG['virakcloudreseller']['button_start'] = 'شروع';
$_LANG['virakcloudreseller']['button_stop'] = 'توقف';
$_LANG['virakcloudreseller']['button_reboot'] = 'راه‌اندازی مجدد';
$_LANG['virakcloudreseller']['button_snapshot'] = 'ایجاد اسنپ‌شات';
$_LANG['virakcloudreseller']['button_manage_snapshots'] = 'مدیریت اسنپ‌شات‌ها';
$_LANG['virakcloudreseller']['button_refresh'] = 'بروزرسانی';
$_LANG['virakcloudreseller']['button_console'] = 'کنسول';

// Copy functionality
$_LANG['virakcloudreseller']['copy_username'] = 'کپی نام کاربری';
$_LANG['virakcloudreseller']['copy_password'] = 'کپی رمز عبور';
$_LANG['virakcloudreseller']['copy_ip'] = 'کپی IP';
$_LANG['virakcloudreseller']['copy_ipv6'] = 'کپی IPv6';
$_LANG['virakcloudreseller']['copy_mac'] = 'کپی MAC';
$_LANG['virakcloudreseller']['show_hide_password'] = 'نمایش/مخفی کردن رمز عبور';

// Snapshot Management
$_LANG['virakcloudreseller']['snapshot_management'] = 'مدیریت اسنپ‌شات';
$_LANG['virakcloudreseller']['create_snapshot'] = 'ایجاد اسنپ‌شات جدید';
$_LANG['virakcloudreseller']['snapshot_name'] = 'نام اسنپ‌شات';
$_LANG['virakcloudreseller']['snapshot_name_placeholder'] = 'نام اسنپ‌شات را وارد کنید (اختیاری)';
$_LANG['virakcloudreseller']['snapshot_name_help'] = 'برای نام خودکار خالی بگذارید';
$_LANG['virakcloudreseller']['existing_snapshots'] = 'اسنپ‌شات‌های موجود';
$_LANG['virakcloudreseller']['snapshot_status'] = 'وضعیت';
$_LANG['virakcloudreseller']['snapshot_created'] = 'ایجاد شده';
$_LANG['virakcloudreseller']['snapshot_size'] = 'اندازه';
$_LANG['virakcloudreseller']['snapshot_actions'] = 'عملیات';
$_LANG['virakcloudreseller']['snapshot_revert'] = 'بازگردانی';
$_LANG['virakcloudreseller']['snapshot_delete'] = 'حذف';
$_LANG['virakcloudreseller']['no_snapshots'] = 'اسنپ‌شاتی یافت نشد';
$_LANG['virakcloudreseller']['no_snapshots_message'] = 'اولین اسنپ‌شات خود را ایجاد کنید.';
$_LANG['virakcloudreseller']['back_to_instance'] = 'بازگشت به جزئیات نمونه';

// Confirmations
$_LANG['virakcloudreseller']['confirm_start'] = 'آیا مطمئن هستید که می‌خواهید این سرور را شروع کنید؟';
$_LANG['virakcloudreseller']['confirm_stop'] = 'آیا مطمئن هستید که می‌خواهید این سرور را متوقف کنید؟';
$_LANG['virakcloudreseller']['confirm_reboot'] = 'آیا مطمئن هستید که می‌خواهید این سرور را راه‌اندازی مجدد کنید؟';
$_LANG['virakcloudreseller']['confirm_snapshot'] = 'آیا مطمئن هستید که می‌خواهید اسنپ‌شات ایجاد کنید؟';
$_LANG['virakcloudreseller']['confirm_revert'] = 'آیا مطمئن هستید که می‌خواهید به این اسنپ‌شات بازگردید؟ این کار نمونه را به این حالت بازگردانده و ممکن است باعث از دست رفتن داده شود.';
$_LANG['virakcloudreseller']['confirm_delete_snapshot'] = 'آیا مطمئن هستید که می‌خواهید این اسنپ‌شات را حذف کنید؟ این عمل قابل بازگشت نیست.';

// Status (legacy)
$_LANG['virakcloudreseller']['status']['running'] = 'در حال اجرا';
$_LANG['virakcloudreseller']['status']['stopped'] = 'متوقف';
$_LANG['virakcloudreseller']['status']['starting'] = 'در حال راه‌اندازی';
$_LANG['virakcloudreseller']['status']['stopping'] = 'در حال توقف';
$_LANG['virakcloudreseller']['status']['rebooting'] = 'در حال راه‌اندازی مجدد';
$_LANG['virakcloudreseller']['status']['migrating'] = 'در حال انتقال';
$_LANG['virakcloudreseller']['status']['error'] = 'خطا';

// Instance information
$_LANG['virakcloudreseller']['instance']['name'] = 'نام نمونه';
$_LANG['virakcloudreseller']['instance']['status'] = 'وضعیت';
$_LANG['virakcloudreseller']['instance']['zone'] = 'منطقه';
$_LANG['virakcloudreseller']['instance']['plan'] = 'پلن';
$_LANG['virakcloudreseller']['instance']['os'] = 'سیستم عامل';
$_LANG['virakcloudreseller']['instance']['created'] = 'ایجاد شده';
$_LANG['virakcloudreseller']['instance']['updated'] = 'آخرین بروزرسانی';

// Networking
$_LANG['virakcloudreseller']['networking']['primaryIp'] = 'آی‌پی اصلی IPv4';
$_LANG['virakcloudreseller']['networking']['primaryIpv6'] = 'آی‌پی اصلی IPv6';
$_LANG['virakcloudreseller']['networking']['macAddress'] = 'آدرس MAC';
$_LANG['virakcloudreseller']['networking']['gateway'] = 'درگاه';
$_LANG['virakcloudreseller']['networking']['netmask'] = 'نقاب شبکه';
$_LANG['virakcloudreseller']['networking']['secondaryIps'] = 'آی‌پی‌های ثانویه';
$_LANG['virakcloudreseller']['networking']['copyIp'] = 'کپی آی‌پی';
$_LANG['virakcloudreseller']['networking']['ipCopied'] = 'آدرس آی‌پی در کلیپ‌بورد کپی شد';

// Hardware specs
$_LANG['virakcloudreseller']['hardware']['cpu'] = 'پردازنده';
$_LANG['virakcloudreseller']['hardware']['memory'] = 'حافظه';
$_LANG['virakcloudreseller']['hardware']['disk'] = 'دیسک';
$_LANG['virakcloudreseller']['hardware']['network'] = 'شبکه';
$_LANG['virakcloudreseller']['hardware']['vCpu'] = 'vCPU';
$_LANG['virakcloudreseller']['hardware']['mbps'] = 'مگابیت بر ثانیه';

// Controls
$_LANG['virakcloudreseller']['controls']['start'] = 'شروع';
$_LANG['virakcloudreseller']['controls']['stop'] = 'توقف';
$_LANG['virakcloudreseller']['controls']['reboot'] = 'راه‌اندازی مجدد';
$_LANG['virakcloudreseller']['controls']['console'] = 'کنسول';
$_LANG['virakcloudreseller']['controls']['reinstall'] = 'نصب مجدد سیستم عامل';
$_LANG['virakcloudreseller']['controls']['confirmAction'] = 'آیا مطمئن هستید که می‌خواهید این نمونه را {action} کنید؟';
$_LANG['virakcloudreseller']['controls']['actionInProgress'] = 'عملیات در حال انجام...';
$_LANG['virakcloudreseller']['controls']['actionSuccess'] = 'عملیات با موفقیت انجام شد';
$_LANG['virakcloudreseller']['controls']['actionFailed'] = 'عملیات ناموفق بود';

// Reinstall OS
$_LANG['virakcloudreseller']['reinstall']['title'] = 'نصب مجدد سیستم عامل';
$_LANG['virakcloudreseller']['reinstall']['description'] = 'این کار سیستم عامل نمونه شما را کاملاً نصب مجدد می‌کند. تمام داده‌ها از بین خواهد رفت.';
$_LANG['virakcloudreseller']['reinstall']['selectImage'] = 'انتخاب سیستم عامل';
$_LANG['virakcloudreseller']['reinstall']['confirmText'] = 'برای تأیید REBUILD تایپ کنید';
$_LANG['virakcloudreseller']['reinstall']['confirmPlaceholder'] = 'REBUILD';
$_LANG['virakcloudreseller']['reinstall']['includeUserData'] = 'شامل داده کاربر';
$_LANG['virakcloudreseller']['reinstall']['includeSshKeys'] = 'شامل کلیدهای SSH';
$_LANG['virakcloudreseller']['reinstall']['proceed'] = 'ادامه نصب مجدد';
$_LANG['virakcloudreseller']['reinstall']['cancel'] = 'لغو';
$_LANG['virakcloudreseller']['reinstall']['confirmError'] = 'لطفاً REBUILD را برای تأیید تایپ کنید';
$_LANG['virakcloudreseller']['reinstall']['inProgress'] = 'نصب مجدد در حال انجام...';
$_LANG['virakcloudreseller']['reinstall']['success'] = 'نصب مجدد با موفقیت انجام شد';

// SSH Keys
$_LANG['virakcloudreseller']['sshKeys']['title'] = 'کلیدهای SSH';
$_LANG['virakcloudreseller']['sshKeys']['description'] = 'مدیریت کلیدهای SSH برای دسترسی امن به نمونه شما';
$_LANG['virakcloudreseller']['sshKeys']['addKey'] = 'افزودن کلید SSH';
$_LANG['virakcloudreseller']['sshKeys']['label'] = 'برچسب';
$_LANG['virakcloudreseller']['sshKeys']['publicKey'] = 'کلید عمومی';
$_LANG['virakcloudreseller']['sshKeys']['created'] = 'ایجاد شده';
$_LANG['virakcloudreseller']['sshKeys']['actions'] = 'عملیات';
$_LANG['virakcloudreseller']['sshKeys']['edit'] = 'ویرایش';
$_LANG['virakcloudreseller']['sshKeys']['delete'] = 'حذف';
$_LANG['virakcloudreseller']['sshKeys']['save'] = 'ذخیره';
$_LANG['virakcloudreseller']['sshKeys']['cancel'] = 'لغو';
$_LANG['virakcloudreseller']['sshKeys']['noKeys'] = 'هیچ کلید SSH پیکربندی نشده';
$_LANG['virakcloudreseller']['sshKeys']['invalidFormat'] = 'فرمت کلید SSH نامعتبر';
$_LANG['virakcloudreseller']['sshKeys']['duplicateKey'] = 'کلید SSH قبلاً وجود دارد';
$_LANG['virakcloudreseller']['sshKeys']['addSuccess'] = 'کلید SSH با موفقیت افزوده شد';
$_LANG['virakcloudreseller']['sshKeys']['updateSuccess'] = 'کلید SSH با موفقیت بروزرسانی شد';
$_LANG['virakcloudreseller']['sshKeys']['deleteSuccess'] = 'کلید SSH با موفقیت حذف شد';

// User Data
$_LANG['virakcloudreseller']['userData']['title'] = 'داده کاربر';
$_LANG['virakcloudreseller']['userData']['description'] = 'اسکریپت cloud-init که در هنگام ایجاد و نصب مجدد نمونه اجرا می‌شود';
$_LANG['virakcloudreseller']['userData']['placeholder'] = '#!/bin/bash
# اسکریپت cloud-init شما اینجا
# مثال:
# apt-get update
# apt-get install -y nginx';
$_LANG['virakcloudreseller']['userData']['save'] = 'ذخیره داده کاربر';
$_LANG['virakcloudreseller']['userData']['saved'] = 'داده کاربر با موفقیت ذخیره شد';
$_LANG['virakcloudreseller']['userData']['invalidFormat'] = 'فرمت داده کاربر نامعتبر';

// Console
$_LANG['virakcloudreseller']['console']['title'] = 'دسترسی کنسول';
$_LANG['virakcloudreseller']['console']['description'] = 'دسترسی مستقیم به کنسول نمونه در مرورگر';
$_LANG['virakcloudreseller']['console']['connecting'] = 'در حال اتصال به کنسول...';
$_LANG['virakcloudreseller']['console']['connectionFailed'] = 'اتصال به کنسول ناموفق بود';
$_LANG['virakcloudreseller']['console']['fullscreen'] = 'تمام صفحه';
$_LANG['virakcloudreseller']['console']['exitFullscreen'] = 'خروج از تمام صفحه';

// Errors
$_LANG['virakcloudreseller']['errors']['serviceNotFound'] = 'داده سرویس یافت نشد';
$_LANG['virakcloudreseller']['errors']['instanceNotFound'] = 'نمونه یافت نشد';
$_LANG['virakcloudreseller']['errors']['apiError'] = 'خطای API';
$_LANG['virakcloudreseller']['errors']['connectionFailed'] = 'اتصال ناموفق بود';
$_LANG['virakcloudreseller']['errors']['unauthorized'] = 'دسترسی غیرمجاز';
$_LANG['virakcloudreseller']['errors']['forbidden'] = 'دسترسی ممنوع';
$_LANG['virakcloudreseller']['errors']['notFound'] = 'منبع یافت نشد';
$_LANG['virakcloudreseller']['errors']['rateLimited'] = 'محدودیت نرخ - لطفاً بعداً تلاش کنید';
$_LANG['virakcloudreseller']['errors']['serverError'] = 'خطای سرور';
$_LANG['virakcloudreseller']['errors']['timeout'] = 'زمان درخواست به پایان رسید';
$_LANG['virakcloudreseller']['errors']['unknown'] = 'خطای نامشخص رخ داد';

// Admin area
$_LANG['virakcloudreseller']['admin']['title'] = 'مدیریت ویراک کلود ریسلر';
$_LANG['virakcloudreseller']['admin']['overview'] = 'نمای کلی';
$_LANG['virakcloudreseller']['admin']['importer'] = 'واردکننده کاتالوگ';
$_LANG['virakcloudreseller']['admin']['queue'] = 'صف';
$_LANG['virakcloudreseller']['admin']['settings'] = 'تنظیمات';
$_LANG['virakcloudreseller']['admin']['instanceId'] = 'شناسه نمونه';
$_LANG['virakcloudreseller']['admin']['lastSync'] = 'آخرین همگام‌سازی';

// Catalog Importer
$_LANG['virakcloudreseller']['importer']['title'] = 'واردکننده کاتالوگ';
$_LANG['virakcloudreseller']['importer']['description'] = 'وارد کردن و مدیریت آیتم‌های کاتالوگ ویراک کلود';
$_LANG['virakcloudreseller']['importer']['selectZone'] = 'انتخاب منطقه';
$_LANG['virakcloudreseller']['importer']['refresh'] = 'بروزرسانی کاتالوگ';
$_LANG['virakcloudreseller']['importer']['createOptions'] = 'ایجاد/بروزرسانی گزینه‌های قابل پیکربندی';
$_LANG['virakcloudreseller']['importer']['zones'] = 'مناطق';
$_LANG['virakcloudreseller']['importer']['offerings'] = 'پیشنهادات سرویس';
$_LANG['virakcloudreseller']['importer']['images'] = 'تصاویر VM';
$_LANG['virakcloudreseller']['importer']['active'] = 'فعال';
$_LANG['virakcloudreseller']['importer']['inactive'] = 'غیرفعال';
$_LANG['virakcloudreseller']['importer']['importSuccess'] = 'کاتالوگ با موفقیت وارد شد';
$_LANG['virakcloudreseller']['importer']['optionsCreated'] = 'گزینه‌های قابل پیکربندی با موفقیت ایجاد شدند';

// Queue
$_LANG['virakcloudreseller']['queue']['title'] = 'مدیریت صف';
$_LANG['virakcloudreseller']['queue']['description'] = 'مدیریت عملیات‌های طولانی مدت';
$_LANG['virakcloudreseller']['queue']['id'] = 'شناسه';
$_LANG['virakcloudreseller']['queue']['relatedItem'] = 'آیتم مرتبط';
$_LANG['virakcloudreseller']['queue']['task'] = 'وظیفه';
$_LANG['virakcloudreseller']['queue']['status'] = 'وضعیت';
$_LANG['virakcloudreseller']['queue']['attempts'] = 'تلاش‌ها';
$_LANG['virakcloudreseller']['queue']['created'] = 'ایجاد شده';
$_LANG['virakcloudreseller']['queue']['updated'] = 'بروزرسانی شده';
$_LANG['virakcloudreseller']['queue']['actions'] = 'عملیات';
$_LANG['virakcloudreseller']['queue']['details'] = 'جزئیات';
$_LANG['virakcloudreseller']['queue']['retry'] = 'تلاش مجدد';
$_LANG['virakcloudreseller']['queue']['pending'] = 'در انتظار';
$_LANG['virakcloudreseller']['queue']['processing'] = 'در حال پردازش';
$_LANG['virakcloudreseller']['queue']['completed'] = 'تکمیل شده';
$_LANG['virakcloudreseller']['queue']['failed'] = 'ناموفق';
$_LANG['virakcloudreseller']['queue']['noItems'] = 'هیچ آیتم صفی یافت نشد';
$_LANG['virakcloudreseller']['queue']['retrySuccess'] = 'وظیفه برای تلاش مجدد در صف قرار گرفت';

// Common
$_LANG['virakcloudreseller']['common']['loading'] = 'در حال بارگذاری...';
$_LANG['virakcloudreseller']['common']['save'] = 'ذخیره';
$_LANG['virakcloudreseller']['common']['cancel'] = 'لغو';
$_LANG['virakcloudreseller']['common']['delete'] = 'حذف';
$_LANG['virakcloudreseller']['common']['edit'] = 'ویرایش';
$_LANG['virakcloudreseller']['common']['close'] = 'بستن';
$_LANG['virakcloudreseller']['common']['refresh'] = 'بروزرسانی';
$_LANG['virakcloudreseller']['common']['search'] = 'جستجو';
$_LANG['virakcloudreseller']['common']['filter'] = 'فیلتر';
$_LANG['virakcloudreseller']['common']['yes'] = 'بله';
$_LANG['virakcloudreseller']['common']['no'] = 'خیر';
$_LANG['virakcloudreseller']['common']['success'] = 'موفق';
$_LANG['virakcloudreseller']['common']['error'] = 'خطا';
$_LANG['virakcloudreseller']['common']['warning'] = 'هشدار';
$_LANG['virakcloudreseller']['common']['info'] = 'اطلاعات';
