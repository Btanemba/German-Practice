<span class="application-status application-status--{{ $entry->status }}">{{ \App\Models\JobApplication::STATUSES[$entry->status] ?? $entry->status }}</span>
