<?php

namespace uhc\game\settings;

use uhc\game\border\BorderReductionType;
use uhc\game\border\BorderType;

class BorderSettings {

    public function __construct(
        public float $initialSize = 1500,
        public float $finalSize = 100,
        public int $speed = 3600,
        public float $blockPerPhase = 50,
        public ?BorderType $type = BorderType::DAMAGE,
        public ?BorderReductionType $reductionType = BorderReductionType::COOLDOWN
    ) {}
}