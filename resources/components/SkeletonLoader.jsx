import React from "react";
import {Skeleton} from "@invoicebox/ui";

import styles from './skeleton-loader.module.css';

const SkeletonLoader = () => {
    return (
        <div className={styles.loader}>
            <Skeleton />
        </div>
    );
};

export default SkeletonLoader;
