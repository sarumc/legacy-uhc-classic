<?php

namespace uhc\game\settings;

use uhc\game\border\BorderReductionType;
use uhc\game\border\BorderType;

class BorderSettings {

    private int $initialSize;
    private int $finalSize;
    private int $speed;
    private BorderType $type;
    private BorderReductionType $reductionType;

    public function __construct(int $initialSize = 1500, int $finalSize = 350, int $speed = 20) {
        $this->initialSize = $initialSize;
        $this->finalSize = $finalSize;
        $this->speed = $speed;
    }

    public function getInitialSize() : int {
        return $this->initialSize;
    }

    public function setInitialSize(int $initialSize) : void {
        $this->initialSize = $initialSize;
    }

    public function getFinalSize() : int {
        return $this->finalSize;
    }

    public function setFinalSize(int $finalSize) : void {
        $this->finalSize = $finalSize;
    }

    public function getSpeed() : int {
        return $this->speed;
    }

    public function setSpeed(int $speed) : void {
        $this->speed = $speed;
    }

    public function getType() : BorderType {
        return $this->type;
    }

    public function setType(BorderType $type) : void {
        $this->type = $type;
    }

    public function getReductionType() : BorderReductionType {
        return $this->reductionType;
    }

    public function setReductionType(BorderReductionType $type) : void {
        $this->reductionType = $type;
    }
}