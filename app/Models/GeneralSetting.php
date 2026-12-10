<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;


class GeneralSetting extends Model
{
    use HasFactory,SoftDeletes;

    /** The fields of one bank account in General Settings > Bank Information. */
    public const BANK_ACCOUNT_FIELDS = [
        'bank_name' => 'Bank Name',
        'account_name' => 'Account Name',
        'account_number' => 'Account Number',
        'branch' => 'Branch',
        'swift_code' => 'SWIFT Code',
    ];

    /** All settings as an array (they are kept as JSON in the single row). */
    public static function values(): array
    {
        $record = static::first();

        return $record && $record->settings ? (json_decode($record->settings, true) ?: []) : [];
    }

    /** General Settings > Bank Information: the accounts customers pay into by bank transfer. */
    public static function bankAccounts(): array
    {
        return static::cleanBankAccounts(static::values()['bank_accounts'] ?? []);
    }

    /** Keeps the known fields, trims them, and drops rows with no bank or account number. */
    public static function cleanBankAccounts($rows): array
    {
        $accounts = [];
        foreach (is_array($rows) ? $rows : [] as $row) {
            if (! is_array($row)) {
                continue;
            }
            $account = [];
            foreach (array_keys(self::BANK_ACCOUNT_FIELDS) as $field) {
                $account[$field] = trim((string) ($row[$field] ?? ''));
            }
            if ($account['bank_name'] !== '' || $account['account_number'] !== '') {
                $accounts[] = $account;
            }
        }

        return $accounts;
    }
}
