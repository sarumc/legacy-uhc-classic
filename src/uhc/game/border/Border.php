<?php

namespace uhc\game\border;

use uhc\game\settings\BorderSettings;
use uhc\listeners\custom\BorderSettingsChangedEvent;
use uhc\Main;
use uhc\tasks\BorderUpdateTask;

class Border {

    private(set) int $size;

    public function __construct(
        private(set) BorderSettings $settings
    ) {
        $this->size = $settings->initialSize;
    }

    public function changeSettings(BorderSettings $newSettings) : void {
        $this->settings = $newSettings;
        $this->size = $newSettings->initialSize;

        new BorderSettingsChangedEvent($this->settings, $newSettings)->call();
    }

    public function start(): void {
        $settings = $this->settings;

        if($settings->reductionType === BorderReductionType::INSTANT) {
            Main::getInstance()->getScheduler()->scheduleDelayedTask(new BorderUpdateTask(), $settings->speed);
            return;
        }

        $speed = $settings->reductionType === BorderReductionType::COOLDOWN ?
            1 :
            ($settings->initialSize - $settings->finalSize) / $settings->blockPerPhase;
        Main::getInstance()->getScheduler()->scheduleRepeatingTask(new BorderUpdateTask(), $speed * 20);
    }

    public function shrink(): bool {
        $settings = $this->settings;

        if($settings->reductionType === BorderReductionType::INSTANT) {
            $this->size = $settings->finalSize;
            return true;
        }

        if($settings->reductionType === BorderReductionType::COOLDOWN) {
            $this->size -= ($settings->initialSize - $settings->finalSize) / $settings->speed;
        } else {
            $this->size -= $settings->blockPerPhase;
        }

        return $this->size <= $settings->finalSize;
    }
}