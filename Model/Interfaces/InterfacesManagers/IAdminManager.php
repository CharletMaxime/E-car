<?php

namespace Model\Interfaces\InterfacesManagers;

interface IAdminManager
{

    /**
     * @access Public
     */
    public function genererRapportProgression();

    /**
     * @access Public
     */
    public function analyserPerformanceMoniteurs();

}