<?php

namespace App\Enums\Translation;

enum SourceEnum: string
{
    case GOOGLE_API = 'google_api';
    case HUMAN_EDITED = 'human_edited';
}
