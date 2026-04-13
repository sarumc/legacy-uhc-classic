<?php

namespace uhc\game\scenarios\list;

use pocketmine\block\BlockTypeIds;
use pocketmine\block\VanillaBlocks;
use pocketmine\event\block\BlockBreakEvent;
use pocketmine\item\VanillaItems;
use uhc\game\Game;
use uhc\game\scenarios\Scenario;
use uhc\game\scenarios\ScenarioId;

class BarebonesScenario extends Scenario {

    public function getId() : ScenarioId {
        return ScenarioId::BAREBONES;
    }

    public function getName() : string {
        return "Barebones";
    }

    public function getDescription() : string {
        return "Barebones";
    }

    public function onBreak(BlockBreakEvent $event) : void {
        $block = $event->getBlock();

        if($block->getTypeId() === BlockTypeIds::GOLD_ORE || $block->getTypeId() === BlockTypeIds::DIAMOND_ORE) {
            Game::getInstance()->getScenarios()->getById(ScenarioId::CUT_CLEAN)->isEnabled()
                ? $event->setDrops([VanillaItems::IRON_INGOT()]) : $event->setDrops([VanillaBlocks::IRON_ORE()->asItem()]);
        }
    }
}