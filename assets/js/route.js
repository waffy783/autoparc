function goPage (newURL,containerId="#content") {
    $(containerId).html('<img id="spinner" src="http://localhost/cfoma/apps/assets/images/Eclipse.gif">');
    setTimeout(function() {
      $(containerId).load(newURL);
    }, 1000);
  }

// resets the menu selection upon entry to this page:
function resetMenu() {
   document.gomenu.selector.selectedIndex = 2;
}
