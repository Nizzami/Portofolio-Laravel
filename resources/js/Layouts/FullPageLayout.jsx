import { FullPageProvider } from "@nizam/react-fullpage-snap";
import AppLayout from "@/Layouts/AppLayout";
import Sidebar from "@/Components/Sidebar";

export default function FullPageLayout({ children }) {
	return (
		<AppLayout>
			<FullPageProvider
				anchors={["home", "about", "projects", "contact"]}
				scrollingSpeed={1000}
				menu="#sidebar"
				lockAnchors={false}>
				<Sidebar />
				{children}
			</FullPageProvider>
		</AppLayout>
	);
}

export const withFullPage = (page) => <FullPageLayout>{page}</FullPageLayout>;
