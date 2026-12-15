/* Plugin to OpenCart by Artem Pitvo | pitov.pro | Commercial License */
/* PhotoSwipe by Dmitry Semenov | photoswipe.com | MIT license */

'use strict';

class PSWP 
{
	constructor(galery) 
	{
		this.galery     = galery
		this.thumbnails = new Array // cache 
		this.galerys    = new Array // cache
		
		this.initHTML()
		this.initGalerys()
	
		// disabled magnificPopup
		if (typeof $.magnificPopup == 'object') {
			document.addEventListener('click', function (e) {
				e = e || window.event
				let target = e.target || e.srcElement

				if (typeof target.getAttribute == 'function' && 
					(target.getAttribute('class') == 'thumbnail' || target.parentNode.getAttribute('class') == 'thumbnail')
				){
					$.magnificPopup.close()
				}
			})
		}

		/* proxy */
		let vars = document.getElementById('PSWP__vars')
			vars = vars ? window.atob(vars.value) : {}

		this.proxy = new Proxy({}, {
			get(target, prop) 
			{
				return vars[prop] || prop;
			},

			set(target, prop, value) 
			{

			}
		}) 
		/* proxy */
	}

	initHTML() 
	{
		let div;

		div           = document.createElement('div');
		div.id        = 'pswp__content' 	
		div.className = 'pswp';

		div.setAttribute('tabindex',    '-1');
		div.setAttribute('role',        'dialog');
		div.setAttribute('aria-hidden', 'true');

		div.innerHTML = 
		`<div class="pswp__bg"></div>
		<div class="pswp__scroll-wrap">
			<div class="pswp__container">
				<div class="pswp__item"></div>
				<div class="pswp__item"></div>
				<div class="pswp__item"></div>
			</div>
			<div class="pswp__ui pswp__ui--hidden">
				<div class="pswp__top-bar">
					<div class="pswp__counter"></div>
					<button class="pswp__button pswp__button--close"></button>
					<button class="pswp__button pswp__button--share"></button>
					<button class="pswp__button pswp__button--fs"></button>
					<button class="pswp__button pswp__button--zoom"></button>
					<div class="pswp__preloader">
						<div class="pswp__preloader__icn">
							<div class="pswp__preloader__cut">
								<div class="pswp__preloader__donut"></div>
							</div>
						</div>
					</div>
				</div>
				<div class="pswp__share-modal pswp__share-modal--hidden pswp__single-tap">
					<div class="pswp__share-tooltip"></div> 
				</div>
				<button class="pswp__button pswp__button--arrow--left"></button>
				<button class="pswp__button pswp__button--arrow--right"></button>
				<div class="pswp__caption">
					<div class="pswp__caption__center"></div>
				</div>
			</div>
		</div>`;

		document.body.insertBefore(div, document.body.lastChild);
	}	

	initGalerys() 
	{
		let self     = this,
			galerys  = document.querySelectorAll(this.galery)

		for (let i = 0; (galerys.length - 1) >= i; i++) {
			galerys[i].setAttribute('data-galery-id', i)
			galerys[i].onclick = function(e) 
			{
				e = e || window.event
        		e.preventDefault ? e.preventDefault() : e.returnValue = false
			
				let items, current_slide_id = 0, current_galery,
					target      = e.target || e.srcElement,
        			target_name = target.tagName && target.tagName.toUpperCase(),
        			target_node = target_name === 'A' ? target : (target_name === 'IMG' ? target.parentNode : false)

				if (!target_node) return	

				items = this.querySelectorAll('a')

				if (items.length) {

					current_galery = this.getAttribute('data-galery-id') || 0
					items 		   = self.parseThumbnail(current_galery, items)
				
					for (let b = 0; (items.length - 1) >= b; b++) {
						if (items[b].el == target_node) {
							current_slide_id = b
							break;
						}
					}
					
					self.openGalery(current_galery, current_slide_id, items)
				}
			}
		}
	}

	parseThumbnail(galery_id, items) 
	{
		let w = false, 
			h = false

		// use cache
		if (this.thumbnails[galery_id] && this.thumbnails.length) { 
			return this.thumbnails[galery_id]
		}

		if (items.length) {
			this.thumbnails[galery_id] = new Array();

			for (let i = 0; items.length - 1 >= i; i++) {
				
				let item = items[i],
					path = typeof item.href !== undefined && item.href

				if (!path) continue

				if (!w || !h) {
					let size = path.split('-').pop().split('.')[0].split('x')

					w = typeof size == 'object' ? size[0] : 500
					h = typeof size == 'object' ? size[1] : 500
				}

				this.thumbnails[galery_id].push({
					src : path,
					w   : w,
					h   : h,
					el  : item
				});
			}

			return this.thumbnails[galery_id]
		}
	}

	openGalery(gallery_id, current_index, items) 
	{
		let gallery,
			html    =  document.getElementById('pswp__content'),
			options = 
			{
				galleryUID       : gallery_id, 
				index 		     : current_index,
				showHideOpacity  : false,
				bgOpacity 		 : .95,
				history 		 : false,
				shareEl 		 : false,
				getThumbBoundsFn : (index) =>  
				{
                	let thumbnail   = items[index].el.getElementsByTagName('img')[0],
                    	pageYScroll = window.pageYOffset || document.documentElement.scrollTop,
                    	rect        = thumbnail.getBoundingClientRect()

                	return { 
                		x : rect.left, 
                		y : rect.top + pageYScroll, 
                		w : rect.width 
                	}
            	}
			}

		if (!items || items.length == 0) {
			throw new Error("Images not found! Selector: " + this.items_selector)
		}

		gallery = new PhotoSwipe( html, PhotoSwipeUI_Default, items, options)
        gallery.init()
	}
}

document.addEventListener('DOMContentLoaded', () => {
	let pswp = new PSWP('.thumbnails');
});