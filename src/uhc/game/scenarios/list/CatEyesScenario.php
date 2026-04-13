<?php

namespace uhc\game\scenarios\list;

use pocketmine\entity\effect\EffectInstance;
use pocketmine\entity\effect\VanillaEffects;
use pocketmine\event\player\PlayerItemConsumeEvent;
use pocketmine\event\player\PlayerJoinEvent;
use pocketmine\item\MilkBucket;
use pocketmine\player\GameMode;
use uhc\game\Game;
use uhc\game\scenarios\Scenario;
use uhc\game\scenarios\ScenarioId;

class CatEyesScenario extends Scenario {

    public function getId() : ScenarioId {
        return ScenarioId::CAT_EYES;
    }

    public function getName() : string {
        return "Cat Eyes";
    }

    public function getDescription() : string {
        return "Cat Eyes";
    }

    public function onPlayerJoin(PlayerJoinEvent $event) : void {
        $player = $event->getPlayer();
        if($player->getGamemode() !== GameMode::SURVIVAL()) return;

        if(Game::getInstance()->isInGame($player)) {
            $player->getEffects()->add(new EffectInstance(VanillaEffects::NIGHT_VISION(), 9999999, 0, false));
        }
    }

    public function onPlayerItemConsume(PlayerItemConsumeEvent $event) : void {
        $player = $event->getPlayer();
        if($player->getGamemode() !== GameMode::SURVIVAL()) return;

        if($event->getItem() instanceof MilkBucket) {
            foreach($player->getEffects()->all() as $effect) {
                if($effect->getType()->getName() != VanillaEffects::NIGHT_VISION()->getName()) {
                    $player->getEffects()->remove($effect->getType());
                }
            }
        }
    }
}