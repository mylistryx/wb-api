<?php

namespace mylistryx\WildberriesApi\DTO\Marketplace;

class CreatePassersData
{
    /**
     * @param string $firstName
     * @param string $lastName
     * @param string $carModel
     * @param string $carNumber
     * @param int    $officeId
     */
    public function __construct(
        private readonly string $firstName,
        private readonly string $lastName,
        private readonly string $carModel,
        private readonly string $carNumber,
        private readonly int $officeId,
    ) {
    }

    /**
     * @return string
     */
    public function getFirstName(): string
    {
        return $this->firstName;
    }

    /**
     * @return string
     */
    public function getLastName(): string
    {
        return $this->lastName;
    }

    /**
     * @return string
     */
    public function getCarModel(): string
    {
        return $this->carModel;
    }

    /**
     * @return string
     */
    public function getCarNumber(): string
    {
        return $this->carNumber;
    }

    /**
     * @return int
     */
    public function getOfficeId(): int
    {
        return $this->officeId;
    }

    /**
     * @return array
     */
    public function toArray(): array
    {
        return [
            'firstName' => $this->getFirstName(),
            'lastName' => $this->getLastName(),
            'carModel' => $this->getCarModel(),
            'carNumber' => $this->getCarNumber(),
            'officeId' => $this->getOfficeId(),
        ];
    }
}
