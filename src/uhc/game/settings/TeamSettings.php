<?php

namespace uhc\game\settings;

use pocketmine\Server;

class TeamSettings {

    public const int MIN_TEAMS = 2;
    public const int MAX_TEAMS = 16;
    public const int MIN_PLAYERS = 2;
    public const int MAX_PLAYERS = 5;

    public function __construct(
        public int $enabled,
        public int $numberOfEnabledTeams,
        public int $maxPlayersPerTeam,
        public bool $random
    ) {}

    /**
     * Create a default TeamSettings instance
     * @return self
     */
    public static function Default() : self {
        $maxPlayers = Server::getInstance()->getMaxPlayers();
        $numberOfTeams = self::MIN_TEAMS;
        $maxPlayersPerTeam = self::MIN_PLAYERS;

        for($i = self::MIN_TEAMS; $i <= self::MAX_TEAMS; $i++) {
            $stop = false;

            for($j = self::MIN_PLAYERS; $j <= self::MAX_PLAYERS; $j++) {
                if($i * $j >= $maxPlayers) {
                    $numberOfTeams = $i;
                    $maxPlayersPerTeam = $j;
                    $stop = true;
                    break;
                }
            }

            if($stop) break;
        }

        return new self(
            false,
            $numberOfTeams,
            $maxPlayersPerTeam,
            false
        );
    }
}