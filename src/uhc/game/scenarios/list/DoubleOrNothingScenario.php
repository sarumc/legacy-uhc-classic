<?php

namespace uhc\game\scenarios\list;

use pocketmine\block\BlockTypeIds;
use pocketmine\event\block\BlockBreakEvent;
use pocketmine\event\EventPriority;
use pocketmine\player\GameMode;
use pocketmine\Server;
use ReflectionException;
use uhc\game\scenarios\Scenario;
use uhc\game\scenarios\ScenarioId;
use uhc\Main;

class DoubleOrNothingScenario extends Scenario {

    public function getId() : ScenarioId {
        return ScenarioId::DOUBLE_OR_NOTHING;
    }

    public function getName() : string {
        return "Double Or Nothing";
    }

    public function getDescription() : string {
        return "Double Or Nothing";
    }

    /**
     * @throws ReflectionException
     */
    protected function register() : void {
        Server::getInstance()->getPluginManager()->registerEvent(
            BlockBreakEvent::class,
            $this->onBreak(...),
            EventPriority::HIGH,
            Main::getInstance()
        );
    }

    public function onBreak(BlockBreakEvent $event) : void {
        if($event->getPlayer()->getGamemode() !== GameMode::SURVIVAL()) return;

        $block = $event->getBlock();
        $validOres = [
            BlockTypeIds::COAL_ORE,
            BlockTypeIds::IRON_ORE,
            BlockTypeIds::GOLD_ORE,
            BlockTypeIds::REDSTONE_ORE,
            BlockTypeIds::LAPIS_LAZULI_ORE,
            BlockTypeIds::DIAMOND_ORE,
        ];

        if(in_array($block->getTypeId(), $validOres)) {
            if(rand(0, 1)) {
                $event->setDrops(array_map(function ($item) {
                    return $item->setCount($item->getCount() * 2); }, $event->getDrops()));
                $event->setXpDropAmount($event->getXpDropAmount() * 2);
            } else {
                $event->setDrops([]);
                $event->setXpDropAmount(0);
            }
        }
    }
}