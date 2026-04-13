<?php

namespace uhc\listeners;

use pocketmine\event\Listener;
use pocketmine\Server;
use uhc\listeners\custom\BorderSettingsChangedEvent;
use uhc\listeners\custom\TeamSettingsChangedEvent;

class GameListeners implements Listener {

    public function onBorderSettingsChanged(BorderSettingsChangedEvent $event) : void {
        $old = $event->getOldSettings();
        $new = $event->getNewSettings();

        Server::getInstance()->broadcastMessage(
            "Changements des paramètres de la bordure :\n" .
            "Taille initiale : " . $old->getInitialSize() . " -> " . $new->getInitialSize() . "\n" .
            "Taille finale : " . $old->getFinalSize() . " -> " . $new->getFinalSize() . "\n" .
            "Vitesse : " . $old->getSpeed() . " -> " . $new->getSpeed()
        );
    }

    public function onTeamSettingsChanged(TeamSettingsChangedEvent $event) : void {
        $old = $event->getOldSettings();
        $new = $event->getNewSettings();

        $server = Server::getInstance();

        if($old->areEnabled() && !$new->areEnabled()) {
            $server->broadcastMessage("Les équipes sont désormais désactivées");
            return;
        }

        if(!$old->areEnabled() && $new->areEnabled()) {
            $server->broadcastMessage("Les équipes sont désormais activées.");
            return;
        }

        $server->broadcastMessage(
            "Changements des paramètres des équipes :\n" .
            "Nombre d'équipes : " . $old->getNumberOfEnabledTeams() . " -> " . $new->getNumberOfEnabledTeams() . "\n" .
            "Nombre de joueurs par équipe : " . $old->getMaxPlayersPerTeam() . " -> " . $new->getMaxPlayersPerTeam() . "\n" .
            "Aléatoire ? " . ($old->areRandomTeams() ? "Oui" : "Non") . " -> " . ($new->areRandomTeams() ? "Oui" : "Non")
        );
    }
}