<?php

namespace Test\FakeDAO;

use Model\Entities\FeedBack;
use DateTime;

class FakeFeedBackDAO {
    private array $fakeDB = [];
    private int $idCounter = 1;

    public function create(object $feedBack): void {
        $feedBack->setId($this->idCounter);
        $this->fakeDB[$this->idCounter] = [
            'IDFeedback' => $this->idCounter,
            'Commentary' => $feedBack->getContent(),
            'date_creation' => $feedBack->getDateCreation()->format('Y-m-d H:i:s'),
            'date_last_modification' => $feedBack->getDateLastModification()
                ? $feedBack->getDateLastModification()->format('Y-m-d H:i:s') : null,
            'IDUser' => $feedBack->getIdAuthor(),
        ];
        $this->idCounter++;
    }

    public function read(int $id): ?FeedBack {
        if (isset($this->fakeDB[$id])) {
            $data = $this->fakeDB[$id];
            $feedBack = new FeedBack();
            $feedBack->setId($data['IDFeedback']);
            $feedBack->setContent($data['Commentary']);
            $feedBack->setDateCreation(new DateTime($data['date_creation']));
            if ($data['date_last_modification']) {
                $feedBack->setDateLastModification(new DateTime($data['date_last_modification']));
            }
            $feedBack->setIdAuthor($data['IDUser']);
            return $feedBack;
        }
        return null;
    }

    public function update(object $feedBack): void {
        $id = $feedBack->getId();
        if (isset($this->fakeDB[$id])) {
            $this->fakeDB[$id] = [
                'IDFeedback' => $id,
                'Commentary' => $feedBack->getContent(),
                'date_creation' => $feedBack->getDateCreation()->format('Y-m-d H:i:s'),
                'date_last_modification' => $feedBack->getDateLastModification()
                    ? $feedBack->getDateLastModification()->format('Y-m-d H:i:s') : null,
                'IDUser' => $feedBack->getIdAuthor(),
            ];
        }
    }

    public function delete(int $id): void {
        unset($this->fakeDB[$id]);
    }

    public function getAll(): array {
        $feedbacks = [];
        foreach ($this->fakeDB as $data) {
            $feedBack = new FeedBack();
            $feedBack->setId($data['IDFeedback']);
            $feedBack->setContent($data['Commentary']);
            $feedBack->setDateCreation(new DateTime($data['date_creation']));
            if ($data['date_last_modification']) {
                $feedBack->setDateLastModification(new DateTime($data['date_last_modification']));
            }
            $feedBack->setIdAuthor($data['IDUser']);
            $feedbacks[] = $feedBack;
        }
        return $feedbacks;
    }

    public function getLastId(): int {
        return $this->idCounter - 1;
    }
}
