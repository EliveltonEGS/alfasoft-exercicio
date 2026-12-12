<?php

namespace App\Service;

use App\Models\Contact;
use App\Repository\Contact\ContactRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

class ContactService
{
    public function __construct(
        private readonly ContactRepositoryInterface $repository
    ) {}

    /**
     * Method getAll
     *
     * @return Collection
     */
    public function getAll(): Collection
    {
        return $this->repository->getAll('name');
    }

    /**
     * Method create
     *
     * @param array $data
     *
     * @return Contact
     */
    public function create(array $data): Contact
    {
        return $this->repository->create($data);
    }

    /**
     * Method update
     *
     * @param array $data
     * @param Contact $contact
     *
     * @return Contact
     */
    public function update(array $data, Contact $contact): Contact
    {
        return $this->repository->update($data, $contact);
    }

    /**
     * Method destroy
     *
     * @param Contact $contact
     *
     * @return bool
     */
    public function destroy(Contact $contact): bool
    {
        return $this->repository->destroy($contact);
    }
}
