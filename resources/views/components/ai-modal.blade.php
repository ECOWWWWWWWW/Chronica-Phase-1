<div id="aiModal"
     class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50 p-4">

    <div class="bg-white rounded-lg shadow-xl max-w-3xl w-full max-h-[90vh] flex flex-col">

        <div class="flex items-center justify-between p-6 border-b border-gray-200">
            <div>
                <h3 class="text-xl text-gray-900">
                    AI Generated Content
                </h3>

                <p class="text-sm text-gray-500">
                    Review and insert AI suggestions
                </p>
            </div>

            <button onclick="closeAIModal()" class="text-gray-500">
                ✕
            </button>
        </div>

        <div class="p-6 overflow-y-auto">
            <div id="aiContent">
                Loading...
            </div>
        </div>

        <div class="flex justify-end gap-3 p-6 border-t border-gray-200">
            <button onclick="closeAIModal()"
                    class="px-4 py-2 border rounded-lg">
                Cancel
            </button>

            <button onclick="insertAIContent()"
                    class="px-4 py-2 bg-blue-600 text-white rounded-lg">
                Insert
            </button>
        </div>

    </div>
</div>