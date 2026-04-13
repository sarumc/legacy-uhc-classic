<?php

namespace uhc\game\scenarios\list;

use pocketmine\event\inventory\InventoryTransactionEvent;
use pocketmine\inventory\PlayerInventory;
use pocketmine\item\VanillaItems;
use uhc\game\scenarios\Scenario;
use uhc\game\scenarios\ScenarioId;

class NineSlotsScenario extends Scenario {

    public function getId() : ScenarioId {
        return ScenarioId::NINE_SLOTS;
    }

    public function getName() : string {
        return "Nine Slots";
    }

    public function getDescription() : string {
        return "Nine Slots";
    }

    public function onInventoryTransaction(InventoryTransactionEvent $event) : void {
        foreach($event->getTransaction()->getInventories() as $inventory) {
            if($inventory instanceof PlayerInventory) {
                for($i = $inventory->getHotbarSize() - 1; $i < $inventory->getSize(); $i++) {
                    $item = $inventory->getItem($i);
                    if($item->getTypeId() !== VanillaItems::AIR()) $event->cancel();
                }
            }
        }
    }
}