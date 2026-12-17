<?php

namespace src\models;

class SaveModel
{

    public function createSaveFile(string $id): int
    {
        $directory = dirname(__DIR__, 2) . '/storage/saves';
        if (!is_dir($directory)) {
            mkdir($directory, 0755, true);
        }

        $filePath = $directory . '/' . basename($id) . '.json';

        $defaultData = [
            'nickname' => 'steve',
            'story_step' => 0,
            'points' => 0,
        ];

        $json = json_encode($defaultData, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        if ($json === false) {
            return 0;
        }

        $result = file_put_contents($filePath, $json);
        return $result === false ? 0 : $result;
    }

        public function readSaveFile(string $id): int
    {
        $directory = dirname(__DIR__, 2) . '/storage/saves';
        $filePath = $directory . '/' . basename($id) . '.json';
        

        return 1;
    }

}