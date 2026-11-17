<?php

namespace Rasadent\Common\Invoice\Enums;

enum InvoiceDetailStatusEnum: int
{
    /**
     * no update in the last 7 days
     */
    case EXPIRED = -2;

    /*
    * When a shop rejects an item
    */
    case REJECTED = -1;

    /*
     * For an item that is just created which has no status
     */
    case WAITING = 0;

    /*
     * When a shop accepts an order item
     */
    case APPROVED = 1;

    /*
     * When item is received by rasadent and is getting prepared to send
     */
    case PREPARING = 2;

    /*
     * when item is delivered to courier to send
     */
    case SENT = 3;

    public function label(): string
    {
        return match ($this) {
            self::EXPIRED => 'منقضی شده',
            self::REJECTED => 'رد شده',
            self::WAITING => 'در انتظار تایید',
            self::APPROVED => 'تایید شده',
            self::PREPARING => 'در حال آماده‌سازی',
            self::SENT => 'ارسال شده',
        };
    }

    public static function tryFromValue(mixed $value): ?self
    {
        if ($value instanceof self) {
            return $value;
        }

        if ($value !== null && is_numeric($value)) {
            return self::tryFrom((int) $value);
        }

        return null;
    }
}
