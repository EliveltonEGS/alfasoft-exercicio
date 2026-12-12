<?php

namespace App\Http\Controllers\Contact;

use App\Http\Controllers\Controller;
use App\Http\Requests\Contact\ContactStoreRequest;
use App\Http\Requests\Contact\ContactUpdateRequest;
use App\Http\Resources\Contact\ContactResource;
use App\Models\Contact;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ContactController extends Controller
{
    /**
     * Method index
     * 
     * Display a listing of the resource.
     *
     * @return View
     */
    public function index(): View
    {
        $contacts = ContactResource::collection(Contact::query()->get());

        return view('contacts.index', ['contacts' => $contacts]);
    }

    /**
     * Method create
     * 
     * Show the form for creating a new resource.
     *
     * @return View
     */
    public function create(): View
    {
        return view('contacts.create');
    }

    /**
     * Method store
     * 
     * Store a newly created resource in storage.
     *
     * @param ContactStoreRequest $request
     *
     * @return RedirectResponse
     */
    public function store(ContactStoreRequest $request): RedirectResponse
    {
        Contact::query()->create($request->validated());

        return redirect()->route('contacts.index')->with('success', 'Contact created successfully.');
    }

    /**
     * Method show
     * 
     * Display the specified resource.
     *
     * @param Contact $contact
     *
     * @return View
     */
    public function show(Contact $contact): View
    {
        return view('contacts.show', ['contact' => $contact]);
    }

    /**
     * Method edit
     * 
     * Show the form for editing the specified resource.
     *
     * @param Contact $contact
     *
     * @return View
     */
    public function edit(Contact $contact): View
    {
        return view('contacts.edit', ['contact' => $contact]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(ContactUpdateRequest $request, Contact $contact): RedirectResponse
    {
        $contact->update($request->validated());

        return redirect()->route('contacts.index')->with('success', 'Contact Update successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
