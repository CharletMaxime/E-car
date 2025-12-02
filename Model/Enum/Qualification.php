<?php

namespace Model\Enum;

enum Qualification : String
{
    case NOT_EVALUATED = 'Non évalué';
    case NOT_ACQUIRED = 'Non acquis';
    case PARTIALLY_ACQUIRED = 'Partiellement acquis';
    case ALMOST_ACQUIRED = 'Presque acquis';
    case ACQUIRED = 'Acquis';
    case PERFECTLY_ACQUIRED = 'Parfaitement acquis';
}
