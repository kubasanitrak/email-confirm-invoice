<?php 
?>

<script>
	(function(){
		const debounce = function(func, delay){
			let timer;
			return function () {     //anonymous function
			const context = this; 
			const args = arguments;
			clearTimeout(timer); 
			timer = setTimeout(()=> {
							func.apply(context, args)
						},delay);
			}
		}
		// THROTTLE
		const throttle = (func, limit) => {
			let lastFunc;
			let lastRan;
			return function() {
				const context = this;
				const args = arguments;
				if (!lastRan) {
					func.apply(context, args)
					lastRan = Date.now();
				} else {
					clearTimeout(lastFunc);
					lastFunc = setTimeout(function() {
							if ((Date.now() - lastRan) >= limit) {
								func.apply(context, args);
								lastRan = Date.now();
							}
					 }, limit - (Date.now() - lastRan));
				}
			}
		}
		const	wrapper = document.getElementById('wrapper-id'),
				content = document.getElementById("contentID"),
				body = document.body,
				_siteHEADER = document.getElementById("headerID"),
				_siteLOGO = document.getElementById("logoID"),
				_invCheckbox = document.getElementById("want_invoiceID"),
				_isGiftCheckbox = document.getElementById("is_giftID"),
				_logoBTN = document.getElementById("logoBtnID");

		let		$scrollDir = "down",
				lastScrollTop,
				_scrollDist = 0,
				_scrollMin = 20,
				iOis_supp = false,
				offsetY,
				_len,
				$sT,
				transT = 0.875,
				_navSwitches = document.querySelectorAll(".nav-switch"),
				_prevDefault = document.querySelectorAll(".prevent-default"),
				_optionalFields = document.querySelectorAll(".optional"),
				_optionalGiftFields = document.querySelectorAll(".optional-gift"),
				observedItem = document.querySelectorAll(".scroll-trigger");
		
		window.addEventListener('load', docLoaded);

		function docLoaded() {
			window.removeEventListener('load', docLoaded);  
			if(wrapper.classList.contains('loading') ) {
						wrapper.classList.remove('loading');
			}
			setUpIObserver();
			if(_invCheckbox) _invCheckbox.addEventListener('change', invCheckboxChange);
			if(_isGiftCheckbox) _isGiftCheckbox.addEventListener('change', giftCheckboxChange);
			// prevenDefaults();
		}
		function giftCheckboxChange() {
			if (this.checked) {
				// console.log("Checkbox is checked.");
				toggleOptionals(this.dataset.group, true);
			} else {
				// console.log("Checkbox is not checked.");
				toggleOptionals(this.dataset.group, false);
			}
		}
		function invCheckboxChange() {
			if (this.checked) {
				// console.log("Checkbox is checked.");
				toggleOptionals(this.dataset.group, true);
			} else {
				// console.log("Checkbox is not checked.");
				toggleOptionals(this.dataset.group, false);
			}
		}
		function toggleOptionals(optionalGroup, paramShow) {
			if(optionalGroup == "gift") {
				_fieldGroup = _optionalGiftFields;
			} else {
				_fieldGroup = _optionalFields;
			}
			_fieldGroup.forEach(function(field) {
				if(paramShow) {
					field.classList.remove('rolled-up');
				} else {
					field.classList.add('rolled-up');
				}
			});
		}
		function prevenDefaults() {
			for(let i=0; i<_prevDefault.length; ++i) {
				_prevDefault[i].addEventListener("click", function(event){
					event.preventDefault();
				});
			}
		}

		function setUpIObserver() {

			var observer = new IntersectionObserver(
				function (entries, observer) {
					entries.forEach(function (entry) {
						if (entry.intersectionRatio > 0) {
							entry.target.classList.add("inView");
							// markMenuItemOnScroll(entry.target.id);
						} else {
							// entry.target.classList.remove("inView");
						}
					});
				},
				{
					// rootMargin: "0px 0px -100px 0px",
					rootMargin: "-100px 0px -100px 0px",
					threshold: 0
				}
			);
			observedItem.forEach(function (obs) {
				observer.observe(obs);
			});
		}

		window.addEventListener('scroll', 
			throttle(function () {
				body.classList.remove("firsttime-load");

				$sT = window.pageYOffset;
				$scrollDir = $sT > lastScrollTop ? "down" : "up";
				if($scrollDir=="up") _scrollDist = lastScrollTop - $sT;
				lastScrollTop = $sT;
				
				if(($scrollDir=="up" && $sT < 150) || ($scrollDir == "up" && _scrollDist > _scrollMin)) {
					toggleSiteHeader(false);
				} else if($scrollDir=="down" && $sT > 150) {
					toggleSiteHeader(true);
				}
			}, 500)
		);

		function toggleSiteHeader(param) {
			if( param ) {
				_siteHEADER.classList.add('header--scrolled');
			} else {
				_siteHEADER.classList.remove('header--scrolled');
			}
			// _hambBTN.checked = false;
			_logoBTN.checked = false;
		}
		function addMenuBtnListeners() {
			for(let i=0; i<_navSwitches.length; ++i) {
				_navSwitches[i].addEventListener('click', menuBtnChange);
			}
		}
		function menuBtnChange() {
			for(let i=0; i<_navSwitches.length; ++i) {
				if( _navSwitches[i] != event.target ) {
					_navSwitches[i].checked = event.target.checked;
				}
			}
		}

		

	})();
</script>