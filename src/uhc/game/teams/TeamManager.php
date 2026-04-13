<?php

namespace uhc\game\teams;

use uhc\game\settings\TeamSettings;
use uhc\listeners\custom\TeamSettingsChangedEvent;

class TeamManager {

    /**
     * @var Team[]
     */
    private array $teams = [];
    private TeamSettings $settings;
    private int $enabledTeams = 0;
    private int $maxPlayersPerTeam = 2;

    public function __construct() {
        $this->init();
        $this->settings = TeamSettings::Default(); 
    }

    public function getTeams() : array {
        return $this->teams;
    }

    public function getSettings() : TeamSettings {
        return $this->settings;
    }

    public function changeSettings(TeamSettings $newSettings) : void {
        new TeamSettingsChangedEvent($this->settings, $newSettings)->call();
        $this->settings = $newSettings;
    }

    public function getNumberOfEnabledTeams() : int {
        return $this->enabledTeams;
    }

    public function getMaxPlayersPerTeam() : int {
        return $this->maxPlayersPerTeam;
    }

    public function disableTeams() : void {
        foreach ($this->teams as $team) {
            $team->disable();
        }
    }

    public function getTeamById(int $id) : ?Team {
        foreach($this->teams as $team) {
            if ($team->getData()->value === $id) return $team;
        }

        return null;
    }

    /**
     * @return Team[]
     */
    public function getEnabledTeams() : array {
        $enabledTeams = [];

        foreach($this->teams as $team) {
            if ($team->isEnabled()) $enabledTeams[] = $team;
        }

        return $enabledTeams;
    }

    private function init() : void {
        foreach(TeamData::cases() as $teamData) {
            $this->teams[] = new Team($teamData);
        }
    }
}