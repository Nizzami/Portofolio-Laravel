import "../css/app.css";
import { createInertiaApp } from "@inertiajs/react";
import { createRoot } from "react-dom/client";
import { config } from "@fortawesome/fontawesome-svg-core";
import "@fortawesome/fontawesome-svg-core/styles.css";
import AppLayout from "@/Layouts/AppLayout";

config.autoAddCss = false;

createInertiaApp({
	title: (title) => title || "Nizam | Portofolio",
	resolve: async (name) => {
		const pages = import.meta.glob("./Pages/**/*.jsx");
		const page = await pages[`./Pages/${name}.jsx`]();
		page.default.layout ??= (page) => <AppLayout>{page}</AppLayout>;
		return page;
	},
	setup({ el, App, props }) {
		createRoot(el).render(<App {...props} />);
	},
	progress: {
		color: "#333333",
		showSpinner: false,
	},
});
