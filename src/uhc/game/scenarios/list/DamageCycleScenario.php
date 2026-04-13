<?php

namespace uhc\game\scenarios\list;

use pocketmine\event\entity\EntityDamageEvent;
use pocketmine\player\GameMode;
use pocketmine\Server;
use pocketmine\utils\TextFormat;
use uhc\game\Game;
use uhc\game\scenarios\Scenario;
use uhc\game\scenarios\ScenarioId;
use uhc\listeners\custom\NewDamageCycleEvent;
use uhc\UPlayer;

class DamageCycleScenario extends Scenario {

    public function getId() : ScenarioId {
        return ScenarioId::DAMAGE_CYCLE;
    }

    public function getName() : string {
        return "Damage Cycle";
    }

    public function getDescription() : string {
        return "Damage Cycle";
    }

    public function onEntityDamage(EntityDamageEvent $event) : void {
        if(!($player = $event->getEntity()) instanceof UPlayer) return;
        if($player->getGamemode() !== GameMode::SURVIVAL()) return;

        if($event->getCause() == Game::getInstance()->getDamageCycle()->getCause()) $player->kill();
    }

    public function onNewDamageCycle(NewDamageCycleEvent $event) : void {
        $damageCycle = Game::getInstance()->getDamageCycle();
        Server::getInstance()->broadcastMessage(
            TextFormat::WHITE . "[" . TextFormat::YELLOW . "DamageCycleScenario" . TextFormat::WHITE . "] " . TextFormat::BOLD . $damageCycle->getName() . "\n" .
            $damageCycle->getDescription()
        );
    }
}