function initTabs() {
    console.log('initTabs called');
    const tabs = document.querySelectorAll('.findus-tab');
    console.log('Found tabs:', tabs.length, tabs);
    const panels = ['tab1', 'tab2'].map(id => document.getElementById(id));
    console.log('Found panels:', panels);

    function setActiveTab(id) {
        console.log('setActiveTab called with id:', id);
        //panels
        panels.forEach(p => {
            if (!p) return;
            p.style.display = (p.id === id) ? 'block' : 'none';
            console.log('Panel', p.id, 'display:', p.style.display);
        });

        //underline active tab
        // tabs.forEach(t => {
        //     const isActive = t.dataset.target === id;
        //     t.style.textDecoration = isActive ? 'underline' : 'none';
        //     t.style.textUnderlineOffset = isActive ? '6px' : '0';
        //     console.log('Tab', t.id, 'active:', isActive, 'decoration:', t.style.textDecoration);
        // });
    }

    tabs.forEach(tab => {
        tab.addEventListener('click', function(e) {
            console.log('Tab clicked:', this.id, this.dataset.target);
            e.preventDefault();
            setActiveTab(this.dataset.target);
        });
    });
    setActiveTab('tab1'); //UAE active first by default
}

// Run immediately if DOM is ready, or wait for it
console.log('Script loaded, document.readyState:', document.readyState);
if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initTabs);
} else {
    initTabs();
}