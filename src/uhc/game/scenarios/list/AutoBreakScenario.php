<?php

namespace uhc\game\scenarios\list;

use pocketmine\block\VanillaBlocks;
use pocketmine\event\block\BlockPlaceEvent;
use pocketmine\player\GameMode;
use pocketmine\scheduler\ClosureTask;
use uhc\game\scenarios\Scenario;
use uhc\game\scenarios\ScenarioId;
use uhc\Main;

class AutoBreakScenario extends Scenario {

    public function getId() : ScenarioId {
        return ScenarioId::AUTO_BREAK;
    }

    public function getName() : string {
        return "Auto Break";
    }

    public function getDescription() : string {
        return "Auto Break";
    }

    public function onBlockPlace(BlockPlaceEvent $event) : void {
        if($event->getPlayer()->getGamemode() !== GameMode::SURVIVAL()) return;

        foreach($event->getTransaction()->getBlocks() as [$x, $y, $z, $block]) {
            Main::getInstance()->getScheduler()->scheduleDelayedTask(new ClosureTask(function() use ($block) {
                $block?->getPosition()->getWorld()->setBlock($block->getPosition()->asVector3(), VanillaBlocks::AIR());
            }), 60*20);
        }
    }
}