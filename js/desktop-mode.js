document.addEventListener('DOMContentLoaded', function() {
    // Tangkap semua link
    var links = document.getElementsByTagName('a');
    for(var i = 0; i < links.length; i++) {
        links[i].addEventListener('click', function(e) {
            // Jika bukan link logout dan bukan link external
            if(!this.href.includes('logout.php') && this.href.includes('localhost')) {
                e.preventDefault();
                window.location.href = this.href;
            }
        });
    }

    // Tangkap form submit
    var forms = document.getElementsByTagName('form');
    for(var i = 0; i < forms.length; i++) {
        forms[i].addEventListener('submit', function(e) {
            // Jika bukan form login
            if(!this.action.includes('login.php')) {
                e.preventDefault();
                this.submit();
            }
        });
    }
}); 