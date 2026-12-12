<?php

namespace App\Repository\Contact;

use App\Models\Contact;
use App\Repository\Shared\BaseRepository;

class ContactRepository extends BaseRepository implements ContactRepositoryInterface
{
    public function __construct(Contact $contact)
    {
        parent::__construct($contact);
    }
}
