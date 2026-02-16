@extends('admin.layouts.app')

@section('content')
<div class="mb-6 flex justify-between items-center">
    <h2 class="text-2xl font-semibold text-gray-800">Content Management</h2>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <!-- Homepage Content -->
    <div class="card p-6">
        <h3 class="text-lg font-semibold text-gray-800 mb-4">Homepage Content</h3>
        <form id="homepageForm" class="space-y-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Hero Title</label>
                <input type="text" id="hero_title" value="{{ $content['homepage']['hero_title'] }}" 
                       class="w-full px-3 py-2 border rounded-lg">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Hero Subtitle</label>
                <input type="text" id="hero_subtitle" value="{{ $content['homepage']['hero_subtitle'] }}" 
                       class="w-full px-3 py-2 border rounded-lg">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Hero Description</label>
                <textarea id="hero_description" rows="3" 
                          class="w-full px-3 py-2 border rounded-lg">{{ $content['homepage']['hero_description'] }}</textarea>
            </div>
            <button type="button" onclick="saveHomepage()" class="btn btn-primary">
                Save Homepage
            </button>
        </form>
    </div>

    <!-- FAQ Content -->
    <div class="card p-6">
        <h3 class="text-lg font-semibold text-gray-800 mb-4">FAQ Content</h3>
        <div id="faqContainer" class="space-y-3">
            @foreach($content['faq']['questions'] as $index => $question)
            <div class="border rounded-lg p-3">
                <input type="text" placeholder="Question" value="{{ $question['question'] }}" 
                       class="w-full px-3 py-2 border rounded mb-2 faq-question">
                <textarea placeholder="Answer" rows="2" 
                          class="w-full px-3 py-2 border rounded faq-answer">{{ $question['answer'] }}</textarea>
                <button type="button" onclick="removeFaqItem(this)" 
                        class="mt-2 text-red-600 hover:text-red-800 text-sm">
                    Remove
                </button>
            </div>
            @endforeach
        </div>
        <button type="button" onclick="addFaqItem()" class="btn btn-secondary mt-3">
            + Add FAQ
        </button>
        <button type="button" onclick="saveFaq()" class="btn btn-primary mt-3 ml-2">
            Save FAQ
        </button>
    </div>

    <!-- Support Information -->
    <div class="card p-6">
        <h3 class="text-lg font-semibold text-gray-800 mb-4">Support Information</h3>
        <form id="supportForm" class="space-y-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Phone</label>
                <input type="text" id="support_phone" value="{{ $content['support']['phone'] }}" 
                       class="w-full px-3 py-2 border rounded-lg">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                <input type="email" id="support_email" value="{{ $content['support']['email'] }}" 
                       class="w-full px-3 py-2 border rounded-lg">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Address</label>
                <input type="text" id="support_address" value="{{ $content['support']['address'] }}" 
                       class="w-full px-3 py-2 border rounded-lg">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Hours</label>
                <input type="text" id="support_hours" value="{{ $content['support']['hours'] }}" 
                       class="w-full px-3 py-2 border rounded-lg">
            </div>
            <button type="button" onclick="saveSupport()" class="btn btn-primary">
                Save Support Info
            </button>
        </form>
    </div>

    <!-- About Content -->
    <div class="card p-6">
        <h3 class="text-lg font-semibold text-gray-800 mb-4">About Page</h3>
        <form id="aboutForm" class="space-y-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Title</label>
                <input type="text" id="about_title" value="{{ $content['about']['title'] }}" 
                       class="w-full px-3 py-2 border rounded-lg">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Content</label>
                <textarea id="about_content" rows="4" 
                          class="w-full px-3 py-2 border rounded-lg">{{ $content['about']['content'] }}</textarea>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Mission</label>
                <textarea id="about_mission" rows="2" 
                          class="w-full px-3 py-2 border rounded-lg">{{ $content['about']['mission'] }}</textarea>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Vision</label>
                <textarea id="about_vision" rows="2" 
                          class="w-full px-3 py-2 border rounded-lg">{{ $content['about']['vision'] }}</textarea>
            </div>
            <button type="button" onclick="saveAbout()" class="btn btn-primary">
                Save About
            </button>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
    function saveHomepage() {
        const data = {
            hero_title: document.getElementById('hero_title').value,
            hero_subtitle: document.getElementById('hero_subtitle').value,
            hero_description: document.getElementById('hero_description').value,
        };

        makeRequest('/admin/cms/update-homepage', {
            method: 'POST',
            body: JSON.stringify(data)
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showSuccess('Homepage content saved successfully');
            } else {
                showError(data.message);
            }
        })
        .catch(error => {
            showError('Failed to save homepage content');
            console.error(error);
        });
    }

    function addFaqItem() {
        const container = document.getElementById('faqContainer');
        const div = document.createElement('div');
        div.className = 'border rounded-lg p-3';
        div.innerHTML = `
            <input type="text" placeholder="Question" class="w-full px-3 py-2 border rounded mb-2 faq-question">
            <textarea placeholder="Answer" rows="2" class="w-full px-3 py-2 border rounded faq-answer"></textarea>
            <button type="button" onclick="removeFaqItem(this)" class="mt-2 text-red-600 hover:text-red-800 text-sm">
                Remove
            </button>
        `;
        container.appendChild(div);
    }

    function removeFaqItem(button) {
        button.parentElement.remove();
    }

    function saveFaq() {
        const questions = [];
        const questionElements = document.querySelectorAll('#faqContainer > div');
        
        questionElements.forEach(element => {
            const question = element.querySelector('.faq-question').value;
            const answer = element.querySelector('.faq-answer').value;
            if (question && answer) {
                questions.push({ question, answer });
            }
        });

        const data = {
            title: 'Frequently Asked Questions',
            questions: questions
        };

        makeRequest('/admin/cms/update-faq', {
            method: 'POST',
            body: JSON.stringify(data)
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showSuccess('FAQ content saved successfully');
            } else {
                showError(data.message);
            }
        })
        .catch(error => {
            showError('Failed to save FAQ content');
            console.error(error);
        });
    }

    function saveSupport() {
        const data = {
            title: 'Customer Support',
            phone: document.getElementById('support_phone').value,
            email: document.getElementById('support_email').value,
            address: document.getElementById('support_address').value,
            hours: document.getElementById('support_hours').value,
            whatsapp: document.getElementById('support_phone').value,
        };

        makeRequest('/admin/cms/update-support', {
            method: 'POST',
            body: JSON.stringify(data)
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showSuccess('Support information saved successfully');
            } else {
                showError(data.message);
            }
        })
        .catch(error => {
            showError('Failed to save support information');
            console.error(error);
        });
    }

    function saveAbout() {
        const data = {
            title: document.getElementById('about_title').value,
            content: document.getElementById('about_content').value,
            mission: document.getElementById('about_mission').value,
            vision: document.getElementById('about_vision').value,
        };

        makeRequest('/admin/cms/update-about', {
            method: 'POST',
            body: JSON.stringify(data)
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showSuccess('About page content saved successfully');
            } else {
                showError(data.message);
            }
        })
        .catch(error => {
            showError('Failed to save about page content');
            console.error(error);
        });
    }
</script>
@endsection
