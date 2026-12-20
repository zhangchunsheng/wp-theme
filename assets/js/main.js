/* 烙馍主题交互：无第三方依赖，尊重减少动态效果设置。 */
(function () {
	'use strict';

	const doc = document;
	const body = doc.body;
	const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

	doc.documentElement.classList.add('lm-js');

	/* 明暗模式 */
	doc.querySelectorAll('[data-theme-toggle]').forEach(function (button) {
		button.setAttribute('aria-pressed', doc.documentElement.getAttribute('data-theme') === 'dark' ? 'true' : 'false');
		button.addEventListener('click', function () {
			const next = doc.documentElement.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
			doc.documentElement.setAttribute('data-theme', next);
			doc.querySelectorAll('[data-theme-toggle]').forEach(function (item) {
				item.setAttribute('aria-pressed', next === 'dark' ? 'true' : 'false');
			});
			try {
				localStorage.setItem('lm-color-mode', next);
			} catch (error) {
				/* 隐私模式下仍允许本次切换。 */
			}
		});
	});

	/* 吸顶头部 */
	const header = doc.querySelector('[data-header]');
	const backTop = doc.querySelector('[data-back-top]');
	let ticking = false;
	function updateScrollUI() {
		const y = window.scrollY;
		if (header) {
			header.classList.toggle('is-sticky', y > 90);
		}
		if (backTop) {
			backTop.classList.toggle('is-visible', y > 520);
		}
		ticking = false;
	}
	window.addEventListener('scroll', function () {
		if (!ticking) {
			window.requestAnimationFrame(updateScrollUI);
			ticking = true;
		}
	}, { passive: true });
	updateScrollUI();
	if (backTop) {
		backTop.addEventListener('click', function () {
			window.scrollTo({ top: 0, behavior: reduceMotion ? 'auto' : 'smooth' });
		});
	}

	/* 移动导航 */
	const menuToggle = doc.querySelector('[data-menu-toggle]');
	const mobileNav = doc.querySelector('[data-mobile-nav]');
	function setMenu(open) {
		const isMobile = window.innerWidth <= 900;
		const wasOpen = body.classList.contains('lm-menu-open');
		body.classList.toggle('lm-menu-open', open);
		if (mobileNav) {
			if (isMobile && !open) {
				mobileNav.setAttribute('inert', '');
			} else {
				mobileNav.removeAttribute('inert');
			}
		}
		if (menuToggle) {
			menuToggle.setAttribute('aria-expanded', open ? 'true' : 'false');
			const label = menuToggle.querySelector('.screen-reader-text');
			if (label) {
				label.textContent = open ? '关闭导航' : '打开导航';
			}
		}
		if (isMobile && open && mobileNav) {
			const firstLink = mobileNav.querySelector('a');
			if (firstLink) {
				window.setTimeout(function () {
					if (body.classList.contains('lm-menu-open')) {
						firstLink.focus();
					}
				}, 30);
			}
		} else if (isMobile && wasOpen && !open && menuToggle && mobileNav && mobileNav.contains(doc.activeElement)) {
			menuToggle.focus();
		}
	}
	if (menuToggle && mobileNav) {
		setMenu(false);
		menuToggle.addEventListener('click', function () {
			setMenu(!body.classList.contains('lm-menu-open'));
		});
		doc.querySelectorAll('[data-menu-close]').forEach(function (button) {
			button.addEventListener('click', function () { setMenu(false); });
		});
		mobileNav.querySelectorAll('a').forEach(function (link) {
			link.addEventListener('click', function () { setMenu(false); });
		});
		window.addEventListener('resize', function () {
			setMenu(false);
		});
	}

	/* 为移动子菜单增加独立展开按钮，保留父菜单链接。 */
	doc.querySelectorAll('.lm-menu .menu-item-has-children').forEach(function (item, index) {
		const link = item.querySelector(':scope > a');
		const submenu = item.querySelector(':scope > .sub-menu');
		if (!link || !submenu) {
			return;
		}
		const toggle = doc.createElement('button');
		toggle.type = 'button';
		toggle.className = 'lm-submenu-toggle';
		toggle.setAttribute('aria-expanded', 'false');
		toggle.setAttribute('aria-label', '展开“' + link.textContent.trim() + '”子菜单');
		toggle.innerHTML = '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>';
		submenu.id = submenu.id || 'lm-submenu-' + index;
		toggle.setAttribute('aria-controls', submenu.id);
		link.after(toggle);
		toggle.addEventListener('click', function () {
			const open = item.classList.toggle('is-submenu-open');
			toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
			toggle.setAttribute('aria-label', (open ? '收起“' : '展开“') + link.textContent.trim() + '”子菜单');
		});
	});

	/* 原生对话框：焦点约束、Escape 和关闭后焦点恢复由浏览器处理。 */
	function openDialog(dialog) {
		if (!dialog || typeof dialog.showModal !== 'function') {
			return;
		}
		if (!dialog.open) {
			dialog.showModal();
		}
		const input = dialog.querySelector('input[type="search"], input[type="text"]');
		if (input) {
			window.setTimeout(function () { input.focus(); }, 30);
		}
	}
	doc.querySelectorAll('[data-dialog-open]').forEach(function (button) {
		button.addEventListener('click', function () {
			openDialog(doc.getElementById(button.getAttribute('data-dialog-open')));
		});
	});
	doc.querySelectorAll('dialog').forEach(function (dialog) {
		dialog.querySelectorAll('[data-dialog-close]').forEach(function (button) {
			button.addEventListener('click', function () { dialog.close(); });
		});
		dialog.addEventListener('click', function (event) {
			if (event.target === dialog) {
				const rect = dialog.getBoundingClientRect();
				const inside = event.clientX >= rect.left && event.clientX <= rect.right && event.clientY >= rect.top && event.clientY <= rect.bottom;
				if (!inside || dialog.hasAttribute('data-lightbox-dialog')) {
					dialog.close();
				}
			}
		});
	});

	/* 图片灯箱 */
	const lightbox = doc.querySelector('[data-lightbox-dialog]');
	doc.querySelectorAll('[data-lightbox]').forEach(function (button) {
		button.addEventListener('click', function () {
			if (!lightbox) {
				return;
			}
			const image = lightbox.querySelector('img');
			image.src = button.getAttribute('data-lightbox');
			image.alt = button.getAttribute('data-lightbox-alt') || '';
			openDialog(lightbox);
		});
	});

	/* 手风琴 */
	doc.querySelectorAll('[data-accordion]').forEach(function (accordion) {
		const autoClose = accordion.getAttribute('data-auto-close') === 'true';
		accordion.querySelectorAll('.lm-accordion-trigger').forEach(function (trigger) {
			trigger.addEventListener('click', function () {
				const item = trigger.closest('.lm-accordion-item');
				const panel = doc.getElementById(trigger.getAttribute('aria-controls'));
				const willOpen = trigger.getAttribute('aria-expanded') !== 'true';
				if (autoClose) {
					accordion.querySelectorAll('.lm-accordion-item').forEach(function (other) {
						if (other === item) {
							return;
						}
						other.classList.remove('is-open');
						const otherTrigger = other.querySelector('.lm-accordion-trigger');
						const otherPanel = otherTrigger ? doc.getElementById(otherTrigger.getAttribute('aria-controls')) : null;
						if (otherTrigger) {
							otherTrigger.setAttribute('aria-expanded', 'false');
						}
						if (otherPanel) {
							otherPanel.hidden = true;
						}
					});
				}
				item.classList.toggle('is-open', willOpen);
				trigger.setAttribute('aria-expanded', willOpen ? 'true' : 'false');
				if (panel) {
					panel.hidden = !willOpen;
				}
			});
		});
	});

	/* 排序表单 */
	doc.querySelectorAll('[data-auto-submit]').forEach(function (select) {
		select.addEventListener('change', function () {
			if (select.form) {
				select.form.submit();
			}
		});
	});

	/* EDD 加购事件后刷新迷你购物车，保留插件原有 Ajax 体验。 */
	const cartPopover = doc.querySelector('.lm-cart-popover');
	function updateCartCount(quantity) {
		doc.querySelectorAll('.lm-cart-count').forEach(function (count) {
			count.textContent = String(Math.max(0, Number(quantity) || 0));
		});
	}
	function refreshMiniCart() {
		if (!cartPopover || !window.fetch) {
			return;
		}
		window.fetch(window.location.href, { credentials: 'same-origin' }).then(function (response) {
			if (!response.ok) {
				throw new Error('cart refresh failed');
			}
			return response.text();
		}).then(function (html) {
			const freshDocument = new DOMParser().parseFromString(html, 'text/html');
			const freshPanel = freshDocument.querySelector('.lm-cart-panel');
			const currentPanel = cartPopover.querySelector('.lm-cart-panel');
			if (freshPanel && currentPanel) {
				currentPanel.replaceWith(freshPanel);
			}
			const freshCount = freshDocument.querySelector('.lm-cart-count');
			if (freshCount) {
				updateCartCount(freshCount.textContent);
			}
		}).catch(function () {
			/* 加购本身仍由 EDD 完成；刷新失败时保留下次页面加载同步。 */
		});
	}
	if (window.jQuery && cartPopover) {
		window.jQuery(document.body).on('edd_cart_item_added edd_cart_item_removed', function (event, response) {
			if (response && typeof response.cart_quantity !== 'undefined') {
				updateCartCount(response.cart_quantity);
			}
			refreshMiniCart();
		});
	}

	/* 正文代码复制 */
	function copyText(text) {
		if (navigator.clipboard && window.isSecureContext) {
			return navigator.clipboard.writeText(text);
		}
		return new Promise(function (resolve, reject) {
			const textarea = doc.createElement('textarea');
			textarea.value = text;
			textarea.style.position = 'fixed';
			textarea.style.opacity = '0';
			doc.body.appendChild(textarea);
			textarea.select();
			try {
				doc.execCommand('copy') ? resolve() : reject(new Error('copy failed'));
			} catch (error) {
				reject(error);
			} finally {
				textarea.remove();
			}
		});
	}
	doc.querySelectorAll('.lm-entry-content pre').forEach(function (pre) {
		const code = pre.querySelector('code');
		const originalText = code ? code.textContent : pre.textContent;
		const button = doc.createElement('button');
		button.type = 'button';
		button.className = 'lm-code-copy';
		button.textContent = '复制代码';
		pre.appendChild(button);
		button.addEventListener('click', function () {
			copyText(originalText).then(function () {
				button.textContent = '已复制';
				window.setTimeout(function () { button.textContent = '复制代码'; }, 1800);
			}).catch(function () {
				button.textContent = '复制失败，请手动选择';
			});
		});
	});

	/* 点击外部关闭账户与购物车的 details 弹层。 */
	doc.addEventListener('click', function (event) {
		doc.querySelectorAll('.lm-header-popover[open]').forEach(function (details) {
			if (!details.contains(event.target)) {
				details.removeAttribute('open');
			}
		});
	});
	doc.addEventListener('keydown', function (event) {
		if (event.key === 'Escape') {
			setMenu(false);
			doc.querySelectorAll('.lm-header-popover[open]').forEach(function (details) {
				details.removeAttribute('open');
			});
		}
	});
})();
