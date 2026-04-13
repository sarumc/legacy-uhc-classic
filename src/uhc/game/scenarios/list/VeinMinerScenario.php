<?php

namespace uhc\game\scenarios\list;

use pocketmine\block\BlockTypeIds;
use pocketmine\event\block\BlockBreakEvent;
use pocketmine\item\VanillaItems;
use uhc\game\scenarios\Scenario;
use uhc\game\scenarios\ScenarioId;
use uhc\utils\Utils;

class VeinMinerScenario extends Scenario {

    public function getId() : ScenarioId {
        return ScenarioId::VEIN_MINER;
    }

    public function getName() : string {
        return "Vein Miner";
    }

    public function getDescription() : string {
        return "Vein Miner";
    }

    public function onBlockBreak(BlockBreakEvent $event) : void {
        $block = $event->getBlock();
        $validOres = [
            BlockTypeIds::COAL_ORE,
            BlockTypeIds::IRON_ORE,
            BlockTypeIds::GOLD_ORE,
            BlockTypeIds::REDSTONE_ORE,
            BlockTypeIds::LAPIS_LAZULI_ORE,
            BlockTypeIds::DIAMOND_ORE,
        ];

        if(in_array($block->getTypeId(), $validOres) && !$event->getItem()->equals(VanillaItems::AIR())) {
            Utils::mineConnectedBlocks($block, $block->getTypeId(), $event->getPlayer());
        }
    }
}