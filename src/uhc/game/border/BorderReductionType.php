<?php

namespace uhc\game\border;

enum BorderReductionType: int {
    case COOLDOWN = 0;
    case COOLDOWN_PER_PHASE = 1;
    case INSTANT = 2;
}