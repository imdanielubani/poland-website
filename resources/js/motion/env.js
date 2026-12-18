/** Shared motion environment flags. */
export const prefersReducedMotion = () => window.matchMedia('(prefers-reduced-motion: reduce)').matches;
export const isTouch = () => window.matchMedia('(hover: none)').matches;
export const isSmall = () => window.matchMedia('(max-width: 767px)').matches;

/** House easing curves (match --ease-brand / --ease-in-out-brand in tokens.css). */
export const EASE = 'power3.out';
export const EASE_IN_OUT = 'power4.inOut';
