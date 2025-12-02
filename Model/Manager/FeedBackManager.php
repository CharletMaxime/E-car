<?php

    namespace Model\Manager;

    use DateTime;
    use Injector\Injector;
    use Model\Entities\FeedBack;
    use Model\Interfaces\InterfacesDAO\IFeedBackDAO;
    use Model\Interfaces\InterfacesManagers\IFeedBackManager;

    /**
     * Class FeedBackManager
     *
     * Manages operations related to feedback.
     *
     * @package Manager
     * @access Public
     * @author Maxence Teixeira
     */
    class FeedBackManager implements IFeedBackManager
    {
        private IFeedBackDAO $feedBackDAO;

        public function __construct(IFeedBackDAO $feedBackDAO = null)
        {
            if (!$feedBackDAO) {
                $this -> feedBackDAO = Injector ::getInstance() -> getFeedBackDAO();
            }
            else {
                $this -> feedBackDAO = $feedBackDAO;
            }
        }

        public function create(array|FeedBack $params): void
        {
            $userId = (int)$_SESSION['userData']['IDUser'];
            $feedBack = $params instanceof FeedBack ? $params : new FeedBack();

            if (is_array($params)) {
                $feedBack -> setIdLesson((int)$params['idLesson']);
                $feedBack -> setContent((string)$params['content']);
                $feedBack -> setIdAuthor($userId);
            }

            $feedBack -> setDateCreation(new DateTime());
            $feedBack -> setDateLastModification(new DateTime());

            $this -> feedBackDAO -> create($feedBack);
        }

        public function createEmptyFeedBack(
            int|null      $idMonitor,
            DateTime|null $date,
            string|null   $content): FeedBack|null
        {
            $fb = new FeedBack();
            $fb -> setIdAuthor($idMonitor);
            $fb -> setDateCreation($date);
            $fb -> setDateLastModification($date);
            $fb -> setContent($content);

            return $fb;
        }

        public function update(?FeedBack $getFeedBack): void
        {
            $this -> feedBackDAO -> update($getFeedBack);
        }

        public function delete(int $id): void
        {
            $this -> feedBackDAO -> delete($id);
        }

        public function read(int $id): FeedBack
        {
            return $this -> feedBackDAO -> read($id);
        }

        public function getLastId(): int
        {
            return $this -> feedBackDAO -> getLastId();
        }

        public function deleteAllByLesson(int $lessonId): void
        {
            $this -> feedBackDAO -> deleteAllByLesson($lessonId);
        }

        public function getFeedbacksByLesson(int $lessonId): array
        {
            return $this -> feedBackDAO -> getFeedBacksByLesson($lessonId);
        }


    }