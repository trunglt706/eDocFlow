<?php
declare(strict_types=1);

namespace App\Enums;

enum FieldType: string
{
    case TEXT = 'TEXT';
    case NUMBER = 'NUMBER';
    case DATE = 'DATE';
    case INLINE_EDITABLE = 'INLINE_EDITABLE';
}
