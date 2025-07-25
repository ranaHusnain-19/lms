/*=============== USER NAVIGATION SCRIPT ===============*/
document.addEventListener('DOMContentLoaded', function() {
    const userMenuButton = document.getElementById('user-menu-button');
    const userDropdown = document.getElementById('user-dropdown-menu');
    
    // Toggle dropdown visibility
    userMenuButton.addEventListener('click', function() {
        const isExpanded = this.getAttribute('aria-expanded') === 'true';
        this.setAttribute('aria-expanded', !isExpanded);
        userDropdown.classList.toggle('hidden');
        
        // Add animation classes
        if (!isExpanded) {
            userDropdown.classList.add('dropdown-enter');
            setTimeout(() => {
                userDropdown.classList.add('dropdown-enter-active');
                userDropdown.classList.remove('dropdown-enter');
            }, 10);
        } else {
            userDropdown.classList.add('dropdown-exit-active');
            setTimeout(() => {
                userDropdown.classList.add('hidden');
                userDropdown.classList.remove('dropdown-exit-active');
            }, 100);
        }
    });
    
    // Close dropdown when clicking outside
    document.addEventListener('click', function(event) {
        const isClickInside = userMenuButton.contains(event.target) || 
                              userDropdown.contains(event.target);
        
        if (!isClickInside && !userDropdown.classList.contains('hidden')) {
            userMenuButton.setAttribute('aria-expanded', 'false');
            userDropdown.classList.add('dropdown-exit-active');
            setTimeout(() => {
                userDropdown.classList.add('hidden');
                userDropdown.classList.remove('dropdown-exit-active');
            }, 100);
        }
    });
});
/*=============== USER NAVIGATION SCRIPT END ===============*/

/*=============== SCROLL SECTIONS ACTIVE LINK ===============*/

const sections = document.querySelectorAll('section[id]');

function scrollActive() {
    const scrollY = window.pageYOffset;

    sections.forEach((current) => {
        const sectionHeight = current.offsetHeight,
              sectionTop = current.offsetTop - 58,
              sectionId = current.getAttribute('id');

        if (scrollY > sectionTop && scrollY <= sectionTop + sectionHeight) {
            document.querySelector('.nav__menu a[href*=' + sectionId + ']').classList.add('active-link');
        } else {
            document.querySelector('.nav__menu a[href*=' + sectionId + ']').classList.remove('active-link'); // Change 'add' to 'remove'
        }
    });
}

window.addEventListener('scroll', scrollActive);

/*=============== SHOW SCROLL UP ===============*/
function scrollUP() {
    const scrollUp = document.getElementById('scroll-up');

    if (window.scrollY >= 350) {
        scrollUp.classList.add('show-scroll');
    } else {
        scrollUp.classList.remove('show-scroll');
    }
}

window.addEventListener('scroll', scrollUP);

const scrollUpButton = document.getElementById('scroll-up');
scrollUpButton.addEventListener('click', (event) => {
    event.preventDefault();
    window.scrollTo({
        top: 0,
        behavior: 'smooth'
    });
});

/*=============== END SCROLL SECTIONS SCRIPT ===============*/

/*=============== CREATE REPORTS SECTIONS SCRIPT ===============*/
    // Initialize CKEditor
    CKEDITOR.replace('report_content', {
        toolbar: [
            { name: 'basicstyles', items: ['Bold', 'Italic', 'Underline'] },
            { name: 'paragraph', items: ['NumberedList', 'BulletedList'] },
            { name: 'align', items: ['JustifyLeft', 'JustifyCenter', 'JustifyRight'] },
            { name: 'styles', items: ['Format'] }
        ],
        on: {
            change: function() {
                updateWordCount();
            }
        }
    });

    // Show/hide initial contact result based on report type
    document.getElementById('report_type').addEventListener('change', function() {
        const initialContactContainer = document.getElementById('initial_contact_result_container');
        const initialContactResult = document.getElementById('initial_contact_result');
        
        if (this.value === 'initial_contact') {
            initialContactContainer.style.display = 'block';
            initialContactResult.required = true;
        } else {
            initialContactContainer.style.display = 'none';
            initialContactResult.required = false;
            // Reset the value when hiding
            initialContactResult.value = '';
        }
    });

    // Word count functionality (frontend only)
    function updateWordCount() {
        const content = CKEDITOR.instances.report_content.getData();
        const text = content.replace(/<[^>]*>/g, ' '); // Strip HTML tags
        const words = text.trim() === '' ? 0 : text.trim().split(/\s+/).length;
        
        document.getElementById('word_count').textContent = words;
        
        // Optional: Change color if over limit
        const wordCountElement = document.getElementById('word_count');
        if (words > 750) {
            wordCountElement.classList.add('text-red-600');
            wordCountElement.classList.remove('text-gray-500');
        } else {
            wordCountElement.classList.remove('text-red-600');
            wordCountElement.classList.add('text-gray-500');
        }
    }
/*=============== END CREATE REPORTS SECTIONS SCRIPT =================*/