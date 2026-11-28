import AppLayout from "@/Layouts/AppLayout";
import Footer from "@/Components/Footer";

export default function FooterLayout({ children }) {
	return (
		<AppLayout>
			{children}
			<Footer />
		</AppLayout>
	);
}

export const withFooter = (page) => <FooterLayout>{page}</FooterLayout>;
