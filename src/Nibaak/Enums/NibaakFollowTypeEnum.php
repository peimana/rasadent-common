<?php

namespace Rasadent\Common\Nibaak\Enums;

enum NibaakFollowTypeEnum: string
{
    // --- ws-admin ---
    case NEW_PAID_ORDER = 'NEW_PAID_ORDER';
    case SHOP_DELAYED_ORDER = 'SHOP_DELAYED_ORDER';
    case SHOP_STALE_STOCK_FOLLOW_UP = 'SHOP_STALE_STOCK_FOLLOW_UP';
    case AUCTION_SHOP_BID_FOLLOW_UP = 'AUCTION_SHOP_BID_FOLLOW_UP';

    // --- ws-app ---
    case NEW_ORDER_FOLLOWUP = 'NEW_ORDER_FOLLOWUP';
    case ORDER_PAYMENT_FAILED = 'ORDER_PAYMENT_FAILED';
    case SHOP_ACCEPTANCE_DELAY = 'SHOP_ACCEPTANCE_DELAY';
    case CREDIT_PURCHASE_REQUEST = 'CREDIT_PURCHASE_REQUEST';
    case NEW_SUPPORT_TICKET = 'NEW_SUPPORT_TICKET';
    case NEW_JET_ORDER = 'NEW_JET_ORDER';
    case NEW_USER_WITHOUT_CART = 'NEW_USER_WITHOUT_CART';
    case ABANDONED_CART = 'ABANDONED_CART';
    case PRODUCT_AVAILABILITY_REQUEST = 'PRODUCT_AVAILABILITY_REQUEST';

    // --- ws-vendor ---
    case VENDOR_REGISTER = 'VENDOR_REGISTER';
    case VENDOR_BANK_ACCOUNT_CREATE = 'VENDOR_BANK_ACCOUNT_CREATE';
    case VENDOR_BANK_ACCOUNT_UPDATE = 'VENDOR_BANK_ACCOUNT_UPDATE';
    case VENDOR_BANK_ACCOUNT_DELETE = 'VENDOR_BANK_ACCOUNT_DELETE';
    case VENDOR_BID_ACCEPT = 'VENDOR_BID_ACCEPT';
    case VENDOR_BID_REJECT = 'VENDOR_BID_REJECT';
    case VENDOR_WITHDRAW_REQUEST = 'VENDOR_WITHDRAW_REQUEST';

    public function label(): string
    {
        return match ($this) {
            self::NEW_PAID_ORDER => 'پیگیری سفارش جدید پرداخت‌شده',
            self::SHOP_DELAYED_ORDER => 'پیگیری عدم تایید سفارش توسط فروشگاه',
            self::SHOP_STALE_STOCK_FOLLOW_UP => 'پیگیری موجودی راکد فروشگاه',
            self::AUCTION_SHOP_BID_FOLLOW_UP => 'پیگیری اعلام قیمت فروشگاه در مناقصه',

            self::NEW_ORDER_FOLLOWUP => 'پیگیری سفارش جدید',
            self::ORDER_PAYMENT_FAILED => 'پیگیری پرداخت ناموفق سفارش',
            self::SHOP_ACCEPTANCE_DELAY => 'تاخیر فروشگاه در تایید سفارش',
            self::CREDIT_PURCHASE_REQUEST => 'درخواست خرید اعتباری',
            self::NEW_SUPPORT_TICKET => 'تیکت پشتیبانی جدید',
            self::NEW_JET_ORDER => 'سفارش جت جدید',
            self::NEW_USER_WITHOUT_CART => 'کاربر جدید بدون سبد خرید',
            self::ABANDONED_CART => 'سبد خرید رها شده',
            self::PRODUCT_AVAILABILITY_REQUEST => 'درخواست موجودی کالا',

            self::VENDOR_REGISTER => 'ثبت‌نام فروشگاه/تامین‌کننده',
            self::VENDOR_BANK_ACCOUNT_CREATE => 'ثبت حساب بانکی فروشگاه',
            self::VENDOR_BANK_ACCOUNT_UPDATE => 'ویرایش حساب بانکی فروشگاه',
            self::VENDOR_BANK_ACCOUNT_DELETE => 'حذف حساب بانکی فروشگاه',
            self::VENDOR_BID_ACCEPT => 'قبول پیشنهاد مناقصه توسط فروشگاه',
            self::VENDOR_BID_REJECT => 'رد پیشنهاد مناقصه توسط فروشگاه',
            self::VENDOR_WITHDRAW_REQUEST => 'درخواست برداشت وجه فروشگاه',
        };
    }

    public function service(): string
    {
        return match ($this) {
            self::NEW_PAID_ORDER,
            self::SHOP_DELAYED_ORDER,
            self::SHOP_STALE_STOCK_FOLLOW_UP,
            self::AUCTION_SHOP_BID_FOLLOW_UP => 'ws-admin',

            self::NEW_ORDER_FOLLOWUP,
            self::ORDER_PAYMENT_FAILED,
            self::SHOP_ACCEPTANCE_DELAY,
            self::CREDIT_PURCHASE_REQUEST,
            self::NEW_SUPPORT_TICKET,
            self::NEW_JET_ORDER,
            self::NEW_USER_WITHOUT_CART,
            self::ABANDONED_CART,
            self::PRODUCT_AVAILABILITY_REQUEST => 'ws-app',

            self::VENDOR_REGISTER,
            self::VENDOR_BANK_ACCOUNT_CREATE,
            self::VENDOR_BANK_ACCOUNT_UPDATE,
            self::VENDOR_BANK_ACCOUNT_DELETE,
            self::VENDOR_BID_ACCEPT,
            self::VENDOR_BID_REJECT,
            self::VENDOR_WITHDRAW_REQUEST => 'ws-vendor',
        };
    }
}
