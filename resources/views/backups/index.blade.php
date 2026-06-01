@extends('layouts.app')
@section('title', 'Backup')

@section('content')
<div class="flex items-center justify-between mb-4">
    <p class="text-sm text-gray-500 dark:text-gray-400">Kelola backup database.</p>
    <form method="POST" action="{{ route('backups.create') }}">@csrf
        <button type="submit" class="inline-flex items-center gap-1 bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Buat Backup
        </button>
    </form>
</div>

<div class="bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="text-left text-xs text-gray-500 dark:text-gray-400 border-b border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-800/50">
                    <th class="px-4 py-3">File</th><th class="px-4 py-3">Size</th><th class="px-4 py-3">User</th><th class="px-4 py-3">Waktu</th><th class="px-4 py-3">Aksi</th>
                </tr>
            </thead>
            <tbody>
            @forelse($backups as $backup)
                <tr class="border-b border-gray-100 dark:border-gray-700/50">
                    <td class="px-4 py-3 font-mono text-sm text-gray-800 dark:text-gray-200">{{ $backup->file_name }}</td>
                    <td class="px-4 py-3 text-gray-600 dark:text-gray-400">{{ $backup->fileSizeFormatted() }}</td>
                    <td class="px-4 py-3 text-gray-600 dark:text-gray-400">{{ $backup->user?->name ?? 'System' }}</td>
                    <td class="px-4 py-3 text-gray-500 dark:text-gray-400">{{ $backup->created_at->format('d/m/Y H:i') }}</td>
                    <td class="px-4 py-3">
                        <div class="flex items-center gap-2">
                            <a href="{{ route('backups.download', $backup) }}" class="text-blue-600 dark:text-blue-400 hover:underline text-xs">Download</a>
                            <form method="POST" action="{{ route('backups.destroy', $backup) }}" x-data @submit.prevent="if(confirm('Hapus backup ini?')) $el.submit()">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-red-600 dark:text-red-400 hover:underline text-xs">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="px-4 py-8 text-center text-gray-500 dark:text-gray-400">Belum ada backup.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    @if($backups->hasPages())
    <div class="px-4 py-3 border-t border-gray-200 dark:border-gray-700">{{ $backups->links() }}</div>
    @endif
</div>
@endsection
