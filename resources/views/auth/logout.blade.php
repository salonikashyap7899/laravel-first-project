<form method="POST" action="{{ route('logout') }}" style="display: inline;">
    @csrf
    <button type="submit" class="text-sm text-gray-700 dark:text-gray-500 underline bg-transparent border-none cursor-pointer">
        Logout
    </button>
</form>
