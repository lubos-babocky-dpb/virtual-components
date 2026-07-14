<?php
namespace Dpb\VirtualComponents\Enums;

enum DataSource: string
{
    case Datahub = 'datahub';
    case Local = 'local';
    case Zeus = 'zeus';

    public function label(): string
    {
        return match($this) {
            self::Datahub => 'Datahub',
            self::Local => 'Local',
            self::Zeus => 'Zeus',
        };
    }

    public static function allValues(): array
    {
        return array_column(self::cases(), 'value');
    }
}