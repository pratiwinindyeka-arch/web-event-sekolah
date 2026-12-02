<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class EventController extends Controller
{
    private function rules(): array
    {
        return [
            'title'       => 'required|string|max:150',
            'description' => 'nullable|string',
            'location'    => 'required|string|max:150',
            'start_at'    => 'required|date',
            'end_at'      => 'required|date|after:start_at',
            'quota'       => 'nullable|integer|min:1',
            'image'       => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048', // maks 2 MB
        ];
    }

    public function index(Request $request)
    {
        $filter = Event::normalizeFilter($request->query('filter'));
        $events = Event::withCount('registrations')->byFilter($filter)->get();
        $counts = Event::filterCounts();

        return view('admin.events.index', compact('events', 'filter', 'counts'));
    }

    public function create() { return view('admin.events.form', ['event' => new Event]); }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules());
        unset($data['image']);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('events', 'public');
        }

        Event::create($data);
        return redirect()->route('admin.events.index')->with('success', 'Event dibuat.');
    }

    public function edit(Event $event) { return view('admin.events.form', compact('event')); }

    public function update(Request $request, Event $event)
    {
        $data = $request->validate($this->rules());
        unset($data['image']);

        if ($request->hasFile('image')) {
            $this->deleteImage($event);
            $data['image'] = $request->file('image')->store('events', 'public');
        } elseif ($request->boolean('remove_image')) {
            $this->deleteImage($event);
            $data['image'] = null;
        }

        $event->update($data);
        return redirect()->route('admin.events.index')->with('success', 'Event diperbarui.');
    }

    public function destroy(Event $event)
    {
        $this->deleteImage($event);
        $event->delete();
        return back()->with('success', 'Event dihapus.');
    }

    private function deleteImage(Event $event): void
    {
        if ($event->image) {
            Storage::disk('public')->delete($event->image);
        }
    }
}
