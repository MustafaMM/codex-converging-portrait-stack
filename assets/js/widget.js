( function( $, window ) {
	'use strict';

	if ( ! window.gsap || ! window.ScrollTrigger || ! window.Flip ) {
		return;
	}

	window.gsap.registerPlugin( window.ScrollTrigger, window.Flip );

	class CodexConvergingPortraitStackHandler extends elementorModules.frontend.handlers.Base {
		onInit() {
			super.onInit();
			this.root = this.$element[ 0 ].querySelector( '.cpsg-widget' );
			this.destroyed = false;

			if ( ! this.root ) {
				return;
			}

			this.stage = this.root.querySelector( '.cpsg-stage' );
			this.gallery = this.root.querySelector( '.cpsg-gallery' );
			this.items = Array.from( this.root.querySelectorAll( '.cpsg-item' ) );
			this.images = Array.from( this.root.querySelectorAll( '.cpsg-image' ) );
			this.caption = this.root.querySelector( '.cpsg-caption' );
			this.targets = this.caption ? [ ...this.items, this.caption ] : this.items;
			this.flipTargets = this.items;
			this.settings = this.readSettings();
			this.resizeTimer = null;
			this.visibilityObserver = null;
			this.visibilityScrollHandler = null;
			this.visibilityFrame = null;
			this.flipTween = null;
			this.captionTween = null;
			this.progressTween = null;
			this.nativeScrollHandler = null;
			this.nativeScrollFrame = null;
			this.nativeDistance = 0;
			this.nativeSmoothing = 0;
			this.motionState = { value: 0 };
			this.resizeHandler = this.onResize.bind( this );

			this.updateViewportWidth();
			window.addEventListener( 'resize', this.resizeHandler, { passive: true } );
			this.setup();

			this.waitForImages().then( () => {
				if ( ! this.destroyed ) {
					this.updateViewportWidth();
					this.updateNativeProgress( true );
				}
			} );
		}

		deferAnimationUntilVisible() {
			const bounds = this.root.getBoundingClientRect();
			const visible = bounds.bottom > 0 && bounds.top < window.innerHeight;

			if ( visible ) {
				this.buildAnimationAtSectionStart();
				return;
			}

			if ( typeof window.IntersectionObserver !== 'function' ) {
				this.buildAnimation();
				return;
			}

			this.visibilityObserver = new window.IntersectionObserver(
				( entries ) => {
					if ( entries.some( ( entry ) => entry.isIntersecting ) ) {
						this.visibilityObserver.disconnect();
						this.visibilityObserver = null;
						this.buildAnimationAtSectionStart();
					}
				},
				{ rootMargin: '0px', threshold: 0 }
			);
			this.visibilityObserver.observe( this.root );
		}

		buildAnimationAtSectionStart() {
			const tryBuild = () => {
				if ( this.destroyed || ! this.root ) {
					return;
				}

				if ( this.visibilityFrame ) {
					window.cancelAnimationFrame( this.visibilityFrame );
				}

				this.visibilityFrame = window.requestAnimationFrame( () => {
					this.visibilityFrame = null;
					const bounds = this.root.getBoundingClientRect();

					if ( bounds.top <= 1 || bounds.bottom <= 0 ) {
						window.removeEventListener( 'scroll', this.visibilityScrollHandler );
						this.visibilityScrollHandler = null;
						this.buildAnimation();
					}
				} );
			};

			this.visibilityScrollHandler = tryBuild;
			window.addEventListener( 'scroll', this.visibilityScrollHandler, { passive: true } );
			tryBuild();
		}

		ensureStartState() {
			if ( ! this.stage || ! this.flipTween || ! this.scrollTrigger ) {
				return;
			}

			const stageTop = this.stage.getBoundingClientRect().top;
			const beforeStart = stageTop > 1;

			if ( beforeStart ) {
				if ( this.progressTween ) {
					this.progressTween.kill();
					this.progressTween = null;
				}

				this.motionState.value = 0;
				this.renderProgress( 0 );
			}
		}

		renderProgress( progress ) {
			const normalized = Math.max( 0, Math.min( 1, progress ) );
			this.root.dataset.cpsgRendered = normalized.toFixed( 4 );

			if ( this.flipTween ) {
				this.flipTween.progress( normalized, true );
			}

			if ( this.captionTween ) {
				this.captionTween.progress( Math.max( 0, Math.min( 1, ( normalized - 0.7 ) / 0.3 ) ), true );
			}
		}

		updateMotionProgress( progress, smoothing ) {
			const normalized = Math.max( 0, Math.min( 1, progress ) );

			if ( this.progressTween ) {
				this.progressTween.kill();
				this.progressTween = null;
			}

			if ( smoothing > 0 ) {
				this.progressTween = window.gsap.to( this.motionState, {
					value: normalized,
					duration: smoothing,
					ease: 'power2.out',
					overwrite: true,
					onUpdate: () => this.renderProgress( this.motionState.value ),
					onComplete: () => {
						this.progressTween = null;
					}
				} );
				return;
			}

			this.motionState.value = normalized;
			this.renderProgress( normalized );
		}

		updateViewportWidth() {
			const width = document.documentElement.clientWidth || window.innerWidth;
			this.root.style.setProperty( '--cpsg-viewport-width', `${ width }px` );
		}

		readSettings() {
			try {
				return JSON.parse( this.root.getAttribute( 'data-cpsg-settings' ) || '{}' );
			} catch ( error ) {
				return {};
			}
		}

		waitForImages() {
			return Promise.allSettled( this.images.map( ( image ) => {
				if ( image.complete ) {
					return image.decode ? image.decode().catch( () => undefined ) : Promise.resolve();
				}

				return new Promise( ( resolve ) => {
					image.addEventListener( 'load', resolve, { once: true } );
					image.addEventListener( 'error', resolve, { once: true } );
				} );
			} ) );
		}

		isEditor() {
			return document.body.classList.contains( 'elementor-editor-active' ) ||
				( window.elementorFrontend && typeof window.elementorFrontend.isEditMode === 'function' && window.elementorFrontend.isEditMode() );
		}

		setup() {
			this.cleanupAnimation();
			this.root.classList.remove( 'cpsg-widget--static', 'cpsg-widget--editor' );
			this.gallery.classList.remove( 'cpsg-gallery--final' );
			if ( this.caption ) {
				this.caption.classList.remove( 'cpsg-caption--prepared' );
			}
			this.resetInlineStyles();

			if ( this.isEditor() ) {
				this.root.classList.add( 'cpsg-widget--editor' );
				return;
			}

			const mobileBehavior = this.settings.mobileBehavior || 'static';
			const minimumWidth = mobileBehavior === 'animate' ? 0 : 768;
			this.media = window.gsap.matchMedia();

			this.media.add(
				`(min-width: ${ minimumWidth }px) and (prefers-reduced-motion: no-preference)`,
				() => {
					this.buildAnimation();
					return () => this.resetInlineStyles();
				}
			);

			this.media.add(
				`(max-width: ${ Math.max( 0, minimumWidth - 1 ) }px), (prefers-reduced-motion: reduce)`,
				() => {
					this.applyStaticState();
					return () => this.root.classList.remove( 'cpsg-widget--static' );
				}
			);
		}

		buildAnimation() {
			if ( ! this.stage || ! this.gallery || ! this.items.length ) {
				return;
			}

			this.root.classList.remove( 'cpsg-widget--static', 'cpsg-widget--editor' );
			this.resetInlineStyles();
			if ( this.caption ) {
				this.caption.classList.add( 'cpsg-caption--prepared' );
			}
			this.gallery.classList.add( 'cpsg-gallery--final' );

			const finalState = window.Flip.getState( this.flipTargets, {
				props: 'filter'
			} );

			this.gallery.classList.remove( 'cpsg-gallery--final' );

			const distance = Math.max( 200, Math.min( 900, Number( this.settings.scrollDistance ) || 300 ) );
			const stagger = Math.max( 0, Math.min( 0.15, Number( this.settings.stagger ) || 0 ) );
			const smoothing = Math.max( 0.05, Math.min( 0.5, Number( this.settings.continuity ) || 0.18 ) );

			if ( this.caption ) {
				window.gsap.set(
					this.caption,
					{
						xPercent: 38,
						y: 0,
						scaleX: 1,
						scaleY: 1,
						opacity: 0
					}
				);
			}

			this.flipTween = window.Flip.to( finalState, {
				duration: 1,
				ease: 'none',
				absolute: false,
				absoluteOnLeave: false,
				scale: true,
				simple: true,
				stagger,
				paused: true
			} );
			this.flipTween.pause( 0 );

			if ( this.caption ) {
				this.captionTween = window.gsap.to(
					this.caption,
					{
						xPercent: 0,
						y: 0,
						scaleX: 1,
						scaleY: 1,
						opacity: 1,
						duration: 1,
						ease: 'none',
						paused: true
					}
				);
				this.captionTween.pause( 0 );
			}

			this.motionState.value = 0;
			this.renderProgress( 0 );

			this.attachNativeScroll( distance, smoothing );
		}

		attachNativeScroll( distance, smoothing ) {
			this.nativeDistance = distance;
			this.nativeSmoothing = smoothing;
			this.nativeScrollHandler = () => {
				if ( this.nativeScrollFrame ) {
					return;
				}

				this.nativeScrollFrame = window.requestAnimationFrame( () => {
					this.nativeScrollFrame = null;
					this.updateNativeProgress();
				} );
			};

			window.addEventListener( 'scroll', this.nativeScrollHandler, { passive: true } );
			this.updateNativeProgress( true );
		}

		updateNativeProgress( immediate = false ) {
			if ( ! this.root || ! this.flipTween || ! this.nativeDistance ) {
				return;
			}

			const scrollPosition = window.scrollY || window.pageYOffset || 0;
			const sectionTop = scrollPosition + this.root.getBoundingClientRect().top;
			const distancePixels = Math.max( 1, window.innerHeight * ( this.nativeDistance / 100 ) );
			const progress = Math.max( 0, Math.min( 1, ( scrollPosition - sectionTop ) / distancePixels ) );

			this.updateMotionProgress( progress, immediate ? 0 : this.nativeSmoothing );
		}

		applyStaticState() {
			this.cleanupTimeline();
			this.resetInlineStyles();
			if ( this.caption ) {
				this.caption.classList.remove( 'cpsg-caption--prepared' );
			}
			this.root.classList.remove( 'cpsg-widget--editor' );
			this.root.classList.add( 'cpsg-widget--static' );
		}

		resetInlineStyles() {
			if ( window.Flip && this.targets && this.targets.length ) {
				window.Flip.killFlipsOf( this.targets );
			}

			if ( this.targets && this.targets.length ) {
				window.gsap.set( this.targets, {
					clearProps: 'position,top,right,bottom,left,width,height,transform,transformOrigin,filter,opacity,margin,padding,zIndex'
				} );
			}
		}

		cleanupTimeline() {
			if ( this.nativeScrollHandler ) {
				window.removeEventListener( 'scroll', this.nativeScrollHandler );
				this.nativeScrollHandler = null;
			}

			if ( this.nativeScrollFrame ) {
				window.cancelAnimationFrame( this.nativeScrollFrame );
				this.nativeScrollFrame = null;
			}

			this.nativeDistance = 0;

			if ( this.scrollTrigger ) {
				this.scrollTrigger.kill( true );
				this.scrollTrigger = null;
			}

			if ( this.timeline ) {
				this.timeline.kill();
				this.timeline = null;
			}

			if ( this.progressTween ) {
				this.progressTween.kill();
				this.progressTween = null;
			}

			if ( this.flipTween ) {
				this.flipTween.kill();
				this.flipTween = null;
			}

			if ( this.captionTween ) {
				this.captionTween.kill();
				this.captionTween = null;
			}

			this.motionState.value = 0;
		}

		cleanupAnimation() {
			if ( this.visibilityObserver ) {
				this.visibilityObserver.disconnect();
				this.visibilityObserver = null;
			}

			if ( this.visibilityScrollHandler ) {
				window.removeEventListener( 'scroll', this.visibilityScrollHandler );
				this.visibilityScrollHandler = null;
			}

			if ( this.visibilityFrame ) {
				window.cancelAnimationFrame( this.visibilityFrame );
				this.visibilityFrame = null;
			}

			if ( this.media ) {
				this.media.revert();
				this.media = null;
			}

			this.cleanupTimeline();
		}

		onResize() {
			window.clearTimeout( this.resizeTimer );
			this.resizeTimer = window.setTimeout( () => {
				if ( ! this.destroyed ) {
					this.updateViewportWidth();
					this.setup();
				}
			}, 220 );
		}

		onDestroy() {
			this.destroyed = true;
			window.clearTimeout( this.resizeTimer );
			window.removeEventListener( 'resize', this.resizeHandler );
			this.cleanupAnimation();
			this.resetInlineStyles();
			if ( this.root ) {
				this.root.classList.remove( 'cpsg-widget--static', 'cpsg-widget--editor' );
			}
			if ( this.caption ) {
				this.caption.classList.remove( 'cpsg-caption--prepared' );
			}
			super.onDestroy();
		}
	}

	window.CodexConvergingPortraitStackHandler = CodexConvergingPortraitStackHandler;

	$( window ).on( 'elementor/frontend/init', () => {
		const addHandler = ( $element ) => {
			elementorFrontend.elementsHandler.addHandler( CodexConvergingPortraitStackHandler, {
				$element
			} );
		};

		elementorFrontend.hooks.addAction( 'frontend/element_ready/cpsg-converging-portrait-stack.default', addHandler );
	} );
}( jQuery, window ) );
