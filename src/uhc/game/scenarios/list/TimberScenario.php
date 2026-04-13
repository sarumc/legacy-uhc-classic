<?php

namespace uhc\game\scenarios\list;

use pocketmine\block\BlockTypeIds;
use pocketmine\event\block\BlockBreakEvent;
use uhc\game\scenarios\Scenario;
use uhc\game\scenarios\ScenarioId;
use uhc\utils\Utils;

class TimberScenario extends Scenario {

    public function getId() : ScenarioId {
        return ScenarioId::TIMBER;
    }

    public function getName() : string {
        return "Timber";
    }

    public function getDescription() : string {
        return "Timber";
    }

    public function onBlockBreak(BlockBreakEvent $event) : void {
        $block = $event->getBlock();

        if($block->getTypeId() == BlockTypeIds::OAK_LOG || $block->getTypeId() == BlockTypeIds::BIRCH_LOG) {
            Utils::mineConnectedBlocks($block, $block->getTypeId());
            $event->setDrops([]);
        }
    }
}