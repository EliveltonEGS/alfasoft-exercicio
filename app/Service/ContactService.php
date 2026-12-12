<?php

namespace App\Service;

use App\Models\Contact;
use Illuminate\Database\Eloquent\Collection;

class ContactService
{
    /**
     * Method getAll
     *
     * @return Collection
     */
    public function getAll(): Collection
    {
        return Contact::query()->orderBy('name')->get();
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
        return Contact::query()->create($data);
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
        $contact->update($data);

        return $contact;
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
        return $contact->delete();
    }
}
