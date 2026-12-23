/**
 * BookingsXP block editor UI. Plain JS on WordPress globals (no build step).
 * The front end is rendered on the server by the [bookingsxp] shortcode renderer.
 */
((wp) => {
	const el = wp.element.createElement;
	const { Fragment } = wp.element;
	const { __ } = wp.i18n;
	const { InspectorControls, useBlockProps } = wp.blockEditor;
	const { PanelBody, Placeholder, SelectControl, TextControl } = wp.components;

	const MODES = [
		{
			label: __("Inline (embedded in the page)", "bookingsxp"),
			value: "inline",
		},
		{ label: __("Popup button", "bookingsxp"), value: "popup" },
		{
			label: __("Floating button (bottom-right)", "bookingsxp"),
			value: "floating",
		},
	];

	const LANGUAGES = [
		{ label: __("Visitor's browser (default)", "bookingsxp"), value: "" },
		{ label: __("English", "bookingsxp"), value: "en" },
		{ label: __("German (Deutsch)", "bookingsxp"), value: "de" },
	];

	const modeLabel = (value) =>
		(MODES.find((m) => m.value === value) || { label: value }).label;

	const Fields = ({ attributes: a, setAttributes: set }) =>
		el(
			Fragment,
			null,
			el(TextControl, {
				label: __("Widget ID", "bookingsxp"),
				help: __(
					"From your BookingsXP dashboard, e.g. w_8fk2m1qz. Leave empty to use a booking URL or the default from Settings.",
					"bookingsxp",
				),
				value: a.widget,
				onChange: (v) => set({ widget: v.trim() }),
				__nextHasNoMarginBottom: true,
			}),
			el(TextControl, {
				label: __("Microsoft Bookings URL", "bookingsxp"),
				help: __(
					"No account needed: paste the link to your public Microsoft Bookings page.",
					"bookingsxp",
				),
				type: "url",
				value: a.url,
				onChange: (v) => set({ url: v.trim() }),
				__nextHasNoMarginBottom: true,
			}),
			el(SelectControl, {
				label: __("Display", "bookingsxp"),
				value: a.mode,
				options: MODES,
				onChange: (v) => set({ mode: v }),
				__nextHasNoMarginBottom: true,
			}),
			el(SelectControl, {
				label: __("Language", "bookingsxp"),
				help: __(
					"Language of the widget's buttons and labels. By default, German browsers see German and everyone else English.",
					"bookingsxp",
				),
				value: a.locale || "",
				options: LANGUAGES,
				onChange: (v) => set({ locale: v }),
				__nextHasNoMarginBottom: true,
			}),
			a.mode !== "inline" &&
				el(TextControl, {
					label: __("Button text", "bookingsxp"),
					placeholder: __("Book a time", "bookingsxp"),
					value: a.buttonText,
					onChange: (v) => set({ buttonText: v }),
					__nextHasNoMarginBottom: true,
				}),
		);

	wp.blocks.registerBlockType("bookingsxp/widget", {
		edit: (props) => {
			const a = props.attributes;
			const blockProps = useBlockProps();
			const source =
				a.widget ||
				a.url ||
				__("default from Settings → BookingsXP", "bookingsxp");
			return el(
				"div",
				blockProps,
				el(
					InspectorControls,
					null,
					el(
						PanelBody,
						{ title: __("Booking widget", "bookingsxp"), initialOpen: true },
						el(Fields, props),
					),
				),
				el(
					Placeholder,
					{
						icon: "calendar-alt",
						label: __("BookingsXP booking widget", "bookingsxp"),
						instructions: `${modeLabel(a.mode)} · ${source}. ${__("The live widget appears on the published page.", "bookingsxp")}`,
					},
					props.isSelected &&
						el(
							"div",
							{ style: { width: "100%", display: "grid", gap: "16px" } },
							el(Fields, props),
						),
				),
			);
		},
		save: () => null,
	});
})(window.wp);
