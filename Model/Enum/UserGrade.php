<?php

namespace Model\Enum;

enum UserGrade: string
{
    case ADMIN = 'ADMIN';
    case MONITOR = 'MONITOR';
    case APPRENTICE = 'APPRENTICE';
}

