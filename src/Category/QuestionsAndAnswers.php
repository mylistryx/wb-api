<?php

namespace mylistryx\WildberriesApi\Category;

use GuzzleHttp\Exception\GuzzleException;
use mylistryx\WildberriesApi\DTO\QuestionsAndAnswersCategory\ArchiveFeedbackData;
use mylistryx\WildberriesApi\DTO\QuestionsAndAnswersCategory\CountQuestionsData;
use mylistryx\WildberriesApi\DTO\QuestionsAndAnswersCategory\CreateTemplateData;
use mylistryx\WildberriesApi\DTO\QuestionsAndAnswersCategory\GetQuestionsData;
use mylistryx\WildberriesApi\DTO\QuestionsAndAnswersCategory\UpdateFeedbackData;
use mylistryx\WildberriesApi\DTO\QuestionsAndAnswersCategory\UpdateQuestionsData;
use mylistryx\WildberriesApi\DTO\QuestionsAndAnswersCategory\UpdateTemplateData;
use mylistryx\WildberriesApi\Enum\TemplateTypeEnum;
use mylistryx\WildberriesApi\Exception\BadRequestException;
use mylistryx\WildberriesApi\Exception\ForbiddenException;
use mylistryx\WildberriesApi\Exception\ManyRequestException;

class QuestionsAndAnswers extends AbstractApiCategory
{
    private const QUESTIONS_COUNT_UNANSWERED = '/api/v1/questions/count-unanswered';
    private const NEW_FEEDBACKS_QUESTIONS = '/api/v1/new-feedbacks-questions';
    private const QUESTIONS_PRODUCT_RATING = '/api/v1/questions/products/rating';
    private const QUESTIONS = '/api/v1/questions';
    private const QUESTIONS_UPDATE = '/api/v1/questions';
    private const QUESTIONS_REPORT = '/api/v1/questions/report';
    private const QUESTIONS_COUNT = '/api/v1/questions/count';
    private const QUESTION = '/api/v1/question';
    private const FEEDBACKS_COUNT_UNANSWERED = '/api/v1/feedbacks/count-unanswered';
    private const PARENT_SUBJECTS = '/api/v1/parent-subjects';
    private const FEEDBACKS_PRODUCTS_RATING = '/api/v1/feedbacks/products/rating';
    private const FEEDBACKS_PRODUCTS_RATING_TOP = '/api/v1/feedbacks/products/rating/top';
    private const FEEDBACKS = '/api/v1/feedbacks';
    private const FEEDBACKS_UPDATE = '/api/v1/feedbacks';
    private const FEEDBACKS_REPORT = '/api/v1/feedbacks/report';
    private const ARCHIVE_FEEDBACKS = '/api/v1/feedbacks/archive';
    private const FEEDBACKS_PRODUCTS_RATING_NM_ID = '/api/v1/feedbacks/products/rating/nmid';
    private const FEEDBACKS_COUNT = '/api/v1/feedbacks/count';
    private const FEEDBACK = '/api/v1/feedback';
    private const TEMPLATES = '/api/v1/templates';
    private const CREATE_TEMPLATE = '/api/v1/templates';
    private const UPDATE_TEMPLATE = '/api/v1/templates';
    private const DELETE_TEMPLATE = '/api/v1/templates';

    /**
     * GET https://feedbacks-api.wildberries.ru/api/v1/questions/count-unanswered
     *
     * Неотвеченные вопросы
     *
     * Метод позволяет получить количество неотвеченных вопросов за сегодня и за всё время.
     *
     * @return array
     *
     * @throws GuzzleException
     * @throws BadRequestException
     * @throws ForbiddenException|ManyRequestException
     */
    public function questionsCountUnanswered(): array
    {
        return $this->apiClient->get(self::QUESTIONS_COUNT_UNANSWERED);
    }

    /**
     * GET https://feedbacks-api.wildberries.ru/api/v1/new-feedbacks-questions
     *
     * Непросмотренные отзывы и вопросы
     *
     * Метод отображает информацию о наличии у продавца непросмотренных отзывов и вопросов.
     *
     * @return array
     *
     * @throws GuzzleException
     * @throws BadRequestException
     * @throws ForbiddenException|ManyRequestException
     */
    public function newFeedbacksQuestions(): array
    {
        return $this->apiClient->get(self::NEW_FEEDBACKS_QUESTIONS);
    }

    /**
     * GET https://feedbacks-api.wildberries.ru/api/v1/questions/products/rating
     *
     * Часто спрашиваемые товары
     *
     * Метод позволяет получить товары, про которые чаще всего спрашивают.
     *
     * @param int $size
     *
     * @return array
     *
     * @throws BadRequestException
     * @throws ForbiddenException
     * @throws GuzzleException|ManyRequestException
     */
    public function questionsProductRating(int $size): array
    {
        $query = [
            'size' => $size,
        ];

        return $this->apiClient->get(self::QUESTIONS_PRODUCT_RATING, $query);
    }

    /**
     * GET https://feedbacks-api.wildberries.ru/api/v1/questions
     *
     * Список вопросов
     *
     * Метод позволяет получить список вопросов по заданным параметрам с пагинацией и сортировкой.
     * За один запрос можно получить 10 000 вопросов, максимум.
     *
     * @param GetQuestionsData $questionsData
     *
     * @return array
     *
     * @throws BadRequestException
     * @throws ForbiddenException
     * @throws GuzzleException|ManyRequestException
     */
    public function questions(GetQuestionsData $questionsData): array
    {
        return $this->apiClient->get(self::QUESTIONS, $questionsData->toArray());
    }

    /**
     * PATCH https://feedbacks-api.wildberries.ru/api/v1/questions
     *
     * Работа с вопросами
     *
     * В зависимости от тела запроса можно:
     * Просмотреть вопрос.
     * Отклонить вопрос.
     * Ответить на вопрос или отредактировать ответ.
     * Отредактировать ответ на вопрос можно в течение 2 месяцев (60 дней), после предоставления ответа и только 1 раз.
     *
     * @param UpdateQuestionsData $questionsData
     *
     * @return array
     *
     * @throws BadRequestException
     * @throws ForbiddenException
     * @throws GuzzleException
     */
    public function questionsUpdate(UpdateQuestionsData $questionsData): array
    {
        return $this->apiClient->patch(self::QUESTIONS_UPDATE, $questionsData->toArray());
    }

    /**
     * GET https://feedbacks-api.wildberries.ru/api/v1/questions/report
     *
     * Получение вопросов в формате XLSX
     *
     * Метод позволяет получить XLSX файл с вопросами в кодировке BASE64.
     *
     * @param bool $isAnswered
     *
     * @return array
     *
     * @throws BadRequestException
     * @throws ForbiddenException
     * @throws GuzzleException|ManyRequestException
     */
    public function questionsReport(bool $isAnswered): array
    {
        $query = [
            'isAnswered' => $isAnswered,
        ];

        return $this->apiClient->get(self::QUESTIONS_REPORT, $query);
    }

    /**
     * GET https://feedbacks-api.wildberries.ru/api/v1/questions/count
     *
     * Количество вопросов
     *
     * Метод позволяет получить количество вопросов.
     *
     * @param CountQuestionsData $questionsData
     *
     * @return array
     *
     * @throws BadRequestException
     * @throws ForbiddenException
     * @throws GuzzleException|ManyRequestException
     */
    public function questionsCount(CountQuestionsData $questionsData): array
    {
        return $this->apiClient->get(self::QUESTIONS_COUNT, $questionsData->toArray());
    }

    /**
     * GET https://feedbacks-api.wildberries.ru/api/v1/question
     *
     * Получить вопрос по Id
     *
     * Метод позволяет получить вопрос по его Id.
     *
     * @param int $id
     *
     * @return array
     *
     * @throws BadRequestException
     * @throws ForbiddenException
     * @throws GuzzleException|ManyRequestException
     */
    public function question(int $id): array
    {
        $query = [
            'id' => $id,
        ];

        return $this->apiClient->get(self::QUESTION, $query);
    }

    /**
     * GET https://feedbacks-api.wildberries.ru/api/v1/feedbacks/count-unanswered
     *
     * Необработанные отзывы
     *
     * Метод позволяет получить количество необработанных отзывов за сегодня,
     * за всё время, и среднюю оценку всех отзывов.
     *
     * @return array
     *
     * @throws BadRequestException
     * @throws ForbiddenException
     * @throws GuzzleException|ManyRequestException
     */
    public function feedbacksCountUnanswered(): array
    {
        return $this->apiClient->get(self::FEEDBACKS_COUNT_UNANSWERED);
    }

    /**
     * GET https://feedbacks-api.wildberries.ru/api/v1/parent-subjects
     *
     * Родительские категории товаров
     *
     * Метод позволяет получить список родительских категорий товаров, которые есть у продавца.
     *
     * @return array
     *
     * @throws BadRequestException
     * @throws ForbiddenException
     * @throws GuzzleException|ManyRequestException
     */
    public function parentSubjects(): array
    {
        return $this->apiClient->get(self::PARENT_SUBJECTS);
    }

    /**
     * GET https://feedbacks-api.wildberries.ru/api/v1/feedbacks/products/rating
     *
     * Средняя оценка товаров по родительской категории
     *
     * Метод позволяет получить среднюю оценку товаров по родительской категории.
     *
     * @param int $subjectId
     *
     * @return array
     *
     * @throws BadRequestException
     * @throws ForbiddenException
     * @throws GuzzleException|ManyRequestException
     */
    public function feedbacksProductsRating(int $subjectId): array
    {
        $query = [
            'subjectId' => $subjectId,
        ];

        return $this->apiClient->get(self::FEEDBACKS_PRODUCTS_RATING, $query);
    }

    /**
     * GET https://feedbacks-api.wildberries.ru/api/v1/feedbacks/products/rating/top
     *
     * Товары с наибольшей и наименьшей средней оценкой по родительской категории
     *
     * Метод позволяет получить список из двух товаров,
     * с наибольшей и наименьшей средней оценкой, по родительской категории.
     *
     * @param int $subjectId
     *
     * @return array
     *
     * @throws BadRequestException
     * @throws ForbiddenException
     * @throws GuzzleException|ManyRequestException
     */
    public function feedbacksProductsRatingTop(int $subjectId): array
    {
        $query = [
            'subjectId' => $subjectId,
        ];

        return $this->apiClient->get(self::FEEDBACKS_PRODUCTS_RATING_TOP, $query);
    }

    /**
     * GET https://feedbacks-api.wildberries.ru/api/v1/feedbacks
     *
     * Список отзывов
     *
     * Метод позволяет получить список отзывов по заданным параметрам с пагинацией и сортировкой.
     *
     * @param GetQuestionsData $questionsData
     *
     * @return array
     *
     * @throws BadRequestException
     * @throws ForbiddenException
     * @throws GuzzleException|ManyRequestException
     */
    public function feedbacks(GetQuestionsData $questionsData): array
    {
        return $this->apiClient->get(self::FEEDBACKS, $questionsData->toArray());
    }

    /**
     * PATCH https://feedbacks-api.wildberries.ru/api/v1/feedbacks
     *
     * Работа с отзывом
     *
     * В зависимости от тела запроса можно:
     * Просмотреть отзыв.
     * Ответить на отзыв, или отредактировать ответ.
     * Отредактировать ответ на отзыв можно в течение 2 месяцев (60 дней), после предоставления ответа и только 1 раз.
     *
     * @param UpdateFeedbackData $questionsData
     *
     * @return array
     *
     * @throws BadRequestException
     * @throws ForbiddenException
     * @throws GuzzleException
     */
    public function feedbacksUpdate(UpdateFeedbackData $questionsData): array
    {
        return $this->apiClient->patch(self::FEEDBACKS_UPDATE, $questionsData->toArray());
    }

    /**
     * GET https://feedbacks-api.wildberries.ru/api/v1/feedbacks/report
     *
     * Получение отзывов в формате XLSX
     *
     * Метод позволяет получить XLSX файл с отзывами в кодировке BASE64.
     * За один запрос можно получить 5000 отзывов.
     * На данный момент всего можно получить 200 000 последних отзывов.
     *
     * @param int | null $skip
     *
     * @return array
     *
     * @throws BadRequestException
     * @throws ForbiddenException
     * @throws GuzzleException|ManyRequestException
     */
    public function feedbacksReport(?int $skip = null): array
    {
        $query = is_null($skip) ? [] : ['skip' => $skip];

        return $this->apiClient->get(self::FEEDBACKS_REPORT, $query);
    }

    /**
     * GET https://feedbacks-api.wildberries.ru/api/v1/feedbacks/archive
     *
     * Список архивных отзывов
     *
     * Метод позволяет получить список архивных отзывов.
     * Отзыв становится архивным если на него предоставлен ответ или ответ не предоставлен в течение 30 дней со дня его публикации.
     *
     * @param ArchiveFeedbackData $data
     *
     * @return array
     *
     * @throws BadRequestException
     * @throws ForbiddenException
     * @throws GuzzleException|ManyRequestException
     */
    public function archiveFeedbacks(ArchiveFeedbackData $data): array
    {
        return $this->apiClient->get(self::ARCHIVE_FEEDBACKS, $data->toArray());
    }

    /**
     * GET https://feedbacks-api.wildberries.ru/api/v1/feedbacks/products/rating/nmid
     *
     * Средняя оценка товара по артикулу WB
     *
     * Метод позволяет получить среднюю оценку товара по его артикулу WB.
     *
     * @param int $nmId
     *
     * @return array
     *
     * @throws BadRequestException
     * @throws ForbiddenException
     * @throws GuzzleException|ManyRequestException
     */
    public function feedbacksProductsRatingNmId(int $nmId): array
    {
        $query = [
            'nmId' => $nmId,
        ];

        return $this->apiClient->get(self::FEEDBACKS_PRODUCTS_RATING_NM_ID, $query);
    }

    /**
     * GET https://feedbacks-api.wildberries.ru/api/v1/feedbacks/count
     *
     * Количество отзывов
     *
     * Метод позволяет получить количество отзывов.
     *
     * @param CountQuestionsData $questionsData
     *
     * @return array
     *
     * @throws BadRequestException
     * @throws ForbiddenException
     * @throws GuzzleException|ManyRequestException
     */
    public function feedbacksCount(CountQuestionsData $questionsData): array
    {
        return $this->apiClient->get(self::FEEDBACKS_COUNT, $questionsData->toArray());
    }

    /**
     * GET https://feedbacks-api.wildberries.ru/api/v1/feedback
     *
     * Получить отзыв по Id
     *
     * Метод позволяет получить отзыв по его Id.
     *
     * @param int $id
     *
     * @return array
     *
     * @throws BadRequestException
     * @throws ForbiddenException
     * @throws GuzzleException|ManyRequestException
     */
    public function feedback(int $id): array
    {
        $query = [
            'id' => $id,
        ];

        return $this->apiClient->get(self::FEEDBACK, $query);
    }

    /**
     * GET https://feedbacks-api.wildberries.ru/api/v1/templates
     *
     * Получить шаблоны ответов
     *
     * Метод позволяет получить шаблоны ответов на отзывы/вопросы.
     *
     * @param TemplateTypeEnum $templateType
     *
     * @return array
     *
     * @throws BadRequestException
     * @throws ForbiddenException
     * @throws GuzzleException|ManyRequestException
     */
    public function templates(TemplateTypeEnum $templateType): array
    {
        $query = [
            'templateType' => $templateType->value,
        ];

        return $this->apiClient->get(self::TEMPLATES, $query);
    }

    /**
     * POST https://feedbacks-api.wildberries.ru/api/v1/templates
     *
     * Создать шаблон
     *
     * Метод позволяет создать шаблон ответа на отзыв/вопрос.
     * Всего можно создать 20 шаблонов. 10 на отзывы и 10 на вопросы.
     * Допустимы любые символы.
     *
     * @param CreateTemplateData $templateData
     *
     * @return array
     *
     * @throws BadRequestException
     * @throws ForbiddenException
     * @throws GuzzleException
     */
    public function createTemplate(CreateTemplateData $templateData): array
    {
        return $this->apiClient->post(self::CREATE_TEMPLATE, $templateData->toArray());
    }

    /**
     * PATCH https://feedbacks-api.wildberries.ru/api/v1/templates
     *
     * Редактировать шаблон
     *
     * Метод позволяет отредактировать шаблон.
     * Допустимы любые символы.
     *
     * @param UpdateTemplateData $templateData
     *
     * @return array
     *
     * @throws BadRequestException
     * @throws ForbiddenException
     * @throws GuzzleException
     */
    public function updateTemplate(UpdateTemplateData $templateData): array
    {
        return $this->apiClient->patch(self::UPDATE_TEMPLATE, $templateData->toArray());
    }

    /**
     * DELETE https://feedbacks-api.wildberries.ru/api/v1/templates
     *
     * Удалить шаблон
     *
     * Метод позволяет удалить шаблон.
     *
     * @param int $id
     *
     * @return array
     *
     * @throws BadRequestException
     * @throws ForbiddenException
     * @throws GuzzleException
     */
    public function deleteTemplate(int $id): array
    {
        $query = [
            'templateID' => $id,
        ];

        return $this->apiClient->delete(self::DELETE_TEMPLATE, $query);
    }
}
