<?php

namespace uhc\tasks;

use pocketmine\event\entity\EntityDamageEvent;
use pocketmine\math\Vector3;
use pocketmine\network\mcpe\protocol\SpawnParticleEffectPacket;
use pocketmine\network\mcpe\protocol\types\DimensionIds;
use pocketmine\scheduler\Task;
use pocketmine\Server;
use uhc\game\border\Border;
use uhc\game\border\BorderType;
use uhc\game\Game;
use uhc\game\scenarios\ScenarioId;
use uhc\listeners\custom\NewDamageCycleEvent;
use uhc\listeners\custom\PvpEnabledEvent;
use uhc\UPlayer;
use uhc\utils\Math;

class UpdateTimeTask extends Task {

    public function onRun() : void {
        $game = Game::getInstance();

        if($game->hasStarted()) {
            if($game->getPvpTime()->equals($game->getDuration())) {
                new PvpEnabledEvent($game->getPvpTime())->call();
            }

            if($game->getScenarios()->getById(ScenarioId::DAMAGE_CYCLE)->isEnabled()) {
                if($game->getDuration()->getMinutes() % 5 == 0) {
                    new NewDamageCycleEvent($game->getDamageCycle())->call();
                }
            }

            $game->getDuration()->addSeconds(1);
            $game->getDuration()->update();

            $border = $game->getBorder();
            $this->applyBorderCheck($border);
        }
    }

    private function applyBorderCheck(Border $border): void {
        $game = Game::getInstance();
        $borderSize = $border->size / 2;

        foreach($game->getPlayers() as $player) {
            $playerX = $player->getPosition()->getX();
            $playerZ = $player->getPosition()->getZ();

            if(
                Math::isBetween(abs($playerX), $borderSize, $borderSize + 15) ||
                Math::isBetween(abs($playerZ), $borderSize, $borderSize + 15)
            ) {
                $this->displayBorderForPlayer($player, $border);
            }

            if(abs($playerX) > $borderSize || abs($playerZ) > $borderSize) {
                if($border->settings->type === BorderType::DAMAGE) {
                    $player->attack(new EntityDamageEvent($player, EntityDamageEvent::CAUSE_CUSTOM, 1));
                    $player->sendSubTitle("Vous êtes dans la bordure !");
                } else {
                    $spawnLocation = Server::getInstance()->getWorldManager()->getDefaultWorld()->getSpawnLocation();
                    $direction = $player->getPosition()->subtractVector($spawnLocation)->normalize();
                    $player->setMotion($direction->multiply(-1.2));
                }
            }
        }
    }

    private function displayBorderForPlayer(UPlayer $player, Border $border): void {
        $borderSize = $border->size / 2;
        $playerPosition = $player->getPosition();
        $playerX = $playerPosition->getX();
        $playerY = $playerPosition->getY();
        $playerZ = $playerPosition->getZ();
        $absPlayerX = abs($playerX);
        $absPlayerZ = abs($playerZ);
        $wallHalfLength = 8;

        if ($absPlayerX > $absPlayerZ) {
            $borderX = ($playerX > 0) ? $borderSize : -$borderSize;
            $startZ = $playerZ - $wallHalfLength;
            $endZ = $playerZ + $wallHalfLength;

            for ($z = $startZ; $z <= $endZ; $z++) {
                if (abs($z) <= $borderSize) {
                    $this->sendParticle($player, new Vector3($borderX, $playerY, $z));
                    $this->sendParticle($player, new Vector3($borderX, $playerY + 1.0, $z));
                }
            }
        } else {
            $borderZ = ($playerZ > 0) ? $borderSize : -$borderSize;
            $startX = $playerX - $wallHalfLength;
            $endX = $playerX + $wallHalfLength;

            for ($x = $startX; $x <= $endX; $x++) {
                if (abs($x) <= $borderSize) {
                    $this->sendParticle($player, new Vector3($x, $playerY, $borderZ));
                    $this->sendParticle($player, new Vector3($x, $playerY + 1.0, $borderZ));
                }
            }
        }
    }

    private function sendParticle(UPlayer $player, Vector3 $vector) : void {
        $packet = SpawnParticleEffectPacket::create(
            dimensionId: DimensionIds::OVERWORLD,
            actorUniqueId: -1,
            position: $vector,
            particleName: "minecraft:basic_flame_particle",
            molangVariablesJson: null
        );

        $player->getNetworkSession()->sendDataPacket($packet);
    }
}