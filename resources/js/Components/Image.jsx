import { forwardRef } from "react";

/**
 * Drop-in replacement for next/image backed by a plain <img>.
 * Supports the props the pages use: fill, width/height, sizes, priority,
 * loading and onLoad. Blur placeholders are ignored.
 */
const Image = forwardRef(function Image(
	{
		src,
		alt = "",
		fill = false,
		priority = false,
		loading,
		style,
		placeholder, // eslint-disable-line no-unused-vars
		blurDataURL, // eslint-disable-line no-unused-vars
		quality, // eslint-disable-line no-unused-vars
		...rest
	},
	ref
) {
	const fillStyle = fill
		? { position: "absolute", inset: 0, width: "100%", height: "100%" }
		: null;

	return (
		<img
			ref={ref}
			src={src}
			alt={alt}
			loading={priority ? "eager" : loading ?? "lazy"}
			fetchPriority={priority ? "high" : undefined}
			decoding="async"
			style={{ ...fillStyle, ...style }}
			{...rest}
		/>
	);
});

export default Image;
